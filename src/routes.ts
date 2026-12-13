import crypto from 'node:crypto';
import path from 'node:path';
import bcrypt from 'bcryptjs';
import { NextFunction, Request, Response, Router } from 'express';
import multer from 'multer';
import {
  diffForHumans,
  digitsOnly,
  formatPrice,
  limitText,
  toUserView,
  ucfirst,
} from './helpers.js';
import { store } from './store.js';
import { PostStatus, PostType, PostWithUser, User } from './types.js';

const ALLOWED_IMAGE_MIMES = new Set(['image/jpeg', 'image/png', 'image/webp']);

const upload = multer({
  storage: multer.memoryStorage(),
  limits: { fileSize: 4 * 1024 * 1024 },
  fileFilter: (_req, file, cb) => {
    if (ALLOWED_IMAGE_MIMES.has(file.mimetype)) {
      cb(null, true);
    } else {
      cb(new Error('The photo must be a file of type: jpg, jpeg, png, webp.'));
    }
  },
});

function withUser(post: ReturnType<typeof store.findPostById>): PostWithUser | null {
  if (!post) return null;
  const owner = store.findUserById(post.user_id);
  return {
    ...post,
    user: owner ? toUserView(owner, (k) => store.hasMedia(k)) : null,
  };
}

function redirectBackWithErrors(
  req: Request,
  res: Response,
  errors: Record<string, string[]>,
  oldInput?: Record<string, string>,
  fallbackUrl = '/',
): void {
  req.session.flashErrors = errors;
  if (oldInput) {
    req.session.flashOld = oldInput;
  }
  const referer = req.get('referer');
  req.session.save(() => {
    res.redirect(referer || fallbackUrl);
  });
}

function redirectWithStatus(req: Request, res: Response, url: string, status: string): void {
  req.session.flashStatus = status;
  req.session.save(() => {
    res.redirect(url);
  });
}

function requireAuth(req: Request, res: Response, next: NextFunction): void {
  if (!res.locals.authUser) {
    res.redirect('/login');
    return;
  }
  next();
}

function requireGuest(req: Request, res: Response, next: NextFunction): void {
  if (res.locals.authUser) {
    res.redirect('/');
    return;
  }
  next();
}

function requireAdmin(req: Request, res: Response, next: NextFunction): void {
  if (!res.locals.authUser) {
    res.redirect('/login');
    return;
  }
  if (!res.locals.authUser.is_admin) {
    res.status(403).send('Forbidden');
    return;
  }
  next();
}

function handlePhotoUpload(fieldName: string) {
  return (req: Request, res: Response, next: NextFunction): void => {
    upload.single(fieldName)(req, res, (err: unknown) => {
      if (err) {
        const message =
          err instanceof multer.MulterError && err.code === 'LIMIT_FILE_SIZE'
            ? 'The photo must not be greater than 4096 kilobytes.'
            : err instanceof Error
              ? err.message
              : 'Photo upload failed.';
        const body = (req.body || {}) as Record<string, string>;
        redirectBackWithErrors(
          req,
          res,
          { [fieldName]: [message] },
          {
            type: body.type || '',
            title: body.title || '',
            location: body.location || '',
            price: body.price || '',
            description: body.description || '',
          },
          req.originalUrl,
        );
        return;
      }
      next();
    });
  };
}

function storeUploadedPhoto(file: Express.Multer.File): string {
  const extFromName = path.extname(file.originalname).replace('.', '').toLowerCase();
  const ext =
    extFromName && ['jpg', 'jpeg', 'png', 'webp'].includes(extFromName)
      ? extFromName
      : file.mimetype === 'image/png'
        ? 'png'
        : file.mimetype === 'image/webp'
          ? 'webp'
          : 'jpg';
  const now = new Date();
  const yyyy = now.getFullYear();
  const mm = String(now.getMonth() + 1).padStart(2, '0');
  const key = `posts/${yyyy}/${mm}/${crypto.randomUUID()}.${ext}`;
  store.saveMedia(key, {
    buffer: file.buffer,
    mimetype: file.mimetype,
    originalName: file.originalname,
  });
  return key;
}

export function createRouter(): Router {
  const router = Router();

  // Populate locals for all templates
  router.use((req, res, next) => {
    const userId = req.session.userId;
    const rawUser: User | undefined = userId ? store.findUserById(userId) : undefined;
    const authUser = rawUser ? toUserView(rawUser, (k) => store.hasMedia(k)) : null;

    const flashStatus = req.session.flashStatus || null;
    const flashErrors = req.session.flashErrors || {};
    const flashOld = req.session.flashOld || {};

    delete req.session.flashStatus;
    delete req.session.flashErrors;
    delete req.session.flashOld;

    res.locals.authUser = authUser;
    res.locals.status = flashStatus;
    res.locals.errors = flashErrors;
    res.locals.allErrors = Object.values(flashErrors).flat();
    res.locals.old = (key: string, fallback: string | number | null | undefined = '') => {
      if (key in flashOld) return flashOld[key];
      return fallback ?? '';
    };
    res.locals.currentPath = req.path;
    res.locals.query = req.query;
    res.locals.title = 'Uni Konet';

    // Formatting helpers
    res.locals.diffForHumans = diffForHumans;
    res.locals.formatPrice = formatPrice;
    res.locals.limitText = limitText;
    res.locals.digitsOnly = digitsOnly;
    res.locals.ucfirst = ucfirst;

    next();
  });

  // Health check
  router.get('/up', (_req, res) => {
    res.status(200).send('OK');
  });

  // Media serving route
  router.use('/media', (req, res) => {
    const mediaPath = req.path.replace(/^\/+/, '');
    if (!mediaPath) {
      res.status(404).send('Not Found');
      return;
    }
    const file = store.getMedia(mediaPath);
    if (!file) {
      res.status(404).send('Not Found');
      return;
    }
    res.setHeader('Content-Type', file.mimetype);
    res.setHeader('Cache-Control', 'public, max-age=3600');
    res.send(file.buffer);
  });

  // Home feed
  router.get('/', (req, res) => {
    const type = typeof req.query.type === 'string' ? req.query.type : '';
    const search = typeof req.query.search === 'string' ? req.query.search : '';

    const rawPosts = store.getAllPosts({ type, search });
    const posts = rawPosts.map((p) => withUser(p)!);

    res.render('posts/index', { posts });
  });

  // Guest auth routes
  router.get('/login', requireGuest, (_req, res) => {
    res.render('auth/login');
  });

  router.post('/login', requireGuest, (req, res) => {
    const email = String(req.body.email || '').trim();
    const password = String(req.body.password || '');

    const errors: Record<string, string[]> = {};
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      errors.email = ['Please enter a valid email address.'];
    }
    if (!password) {
      errors.password = ['The password field is required.'];
    }

    if (Object.keys(errors).length > 0) {
      redirectBackWithErrors(req, res, errors, { email }, '/login');
      return;
    }

    const user = store.findUserByEmail(email);
    if (!user || !bcrypt.compareSync(password, user.passwordHash)) {
      redirectBackWithErrors(
        req,
        res,
        { email: ['Invalid email or password.'] },
        { email },
        '/login',
      );
      return;
    }

    req.session.userId = user.id;
    redirectWithStatus(req, res, '/', 'Welcome back to Uni Konet!');
  });

  router.get('/register', requireGuest, (_req, res) => {
    res.render('auth/register');
  });

  router.post('/register', requireGuest, (req, res) => {
    const name = String(req.body.name || '').trim();
    const username = String(req.body.username || '').trim();
    const email = String(req.body.email || '').trim();
    const department = String(req.body.department || '').trim() || null;
    const level = String(req.body.level || '').trim() || null;
    const whatsapp = String(req.body.whatsapp || '').trim() || null;
    const password = String(req.body.password || '');
    const passwordConfirmation = String(req.body.password_confirmation || '');

    const oldInput = {
      name,
      username,
      email,
      department: department ?? '',
      level: level ?? '',
      whatsapp: whatsapp ?? '',
    };

    const errors: Record<string, string[]> = {};
    if (!name || name.length > 120) {
      errors.name = ['Name is required and must be 120 characters or fewer.'];
    }
    if (!username || username.length > 50 || !/^[a-zA-Z0-9_-]+$/.test(username)) {
      errors.username = [
        'Username may only contain letters, numbers, dashes, and underscores.',
      ];
    } else if (store.findUserByUsername(username)) {
      errors.username = ['The username has already been taken.'];
    }

    if (!email || email.length > 150 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      errors.email = ['Please provide a valid email address.'];
    } else if (store.findUserByEmail(email)) {
      errors.email = ['The email has already been taken.'];
    }

    if (password.length < 6) {
      errors.password = ['The password field must be at least 6 characters.'];
    } else if (password !== passwordConfirmation) {
      errors.password = ['The password field confirmation does not match.'];
    }

    if (Object.keys(errors).length > 0) {
      redirectBackWithErrors(req, res, errors, oldInput, '/register');
      return;
    }

    const user = store.createUser({
      name,
      username,
      email,
      department,
      level,
      whatsapp,
      password,
    });

    req.session.userId = user.id;
    redirectWithStatus(
      req,
      res,
      '/',
      'Account created! You can now post on Uni Konet.',
    );
  });

  router.get('/forgot-password', requireGuest, (_req, res) => {
    res.render('auth/forgot-password');
  });

  router.post('/forgot-password', requireGuest, (req, res) => {
    const email = String(req.body.email || '').trim();
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      redirectBackWithErrors(
        req,
        res,
        { email: ['Please provide a valid email address.'] },
        { email },
        '/forgot-password',
      );
      return;
    }

    const user = store.findUserByEmail(email);
    if (!user) {
      redirectBackWithErrors(
        req,
        res,
        { email: ["We can't find a user with that email address."] },
        { email },
        '/forgot-password',
      );
      return;
    }

    const token = crypto.randomBytes(24).toString('hex');
    store.createResetToken(user.email, token);
    const resetPath = `/reset-password/${token}?email=${encodeURIComponent(user.email)}`;
    console.info(`[Uni Konet] Password reset link generated for ${user.email}: ${resetPath}`);

    redirectWithStatus(
      req,
      res,
      '/forgot-password',
      'We have emailed your password reset link.',
    );
  });

  router.get('/reset-password/:token', requireGuest, (req, res) => {
    res.render('auth/reset-password', {
      token: req.params.token,
      email: typeof req.query.email === 'string' ? req.query.email : '',
    });
  });

  router.post('/reset-password', requireGuest, (req, res) => {
    const token = String(req.body.token || '').trim();
    const email = String(req.body.email || '').trim();
    const password = String(req.body.password || '');
    const passwordConfirmation = String(req.body.password_confirmation || '');

    const errors: Record<string, string[]> = {};
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      errors.email = ['Please enter a valid email address.'];
    }
    if (password.length < 8) {
      errors.password = ['The password field must be at least 8 characters.'];
    } else if (password !== passwordConfirmation) {
      errors.password = ['The password field confirmation does not match.'];
    }

    if (Object.keys(errors).length > 0) {
      redirectBackWithErrors(req, res, errors, { email }, `/reset-password/${token}`);
      return;
    }

    const tokenEntry = store.findResetToken(token);
    const user = store.findUserByEmail(email);
    if (!tokenEntry || !user || tokenEntry.email !== user.email.toLowerCase()) {
      redirectBackWithErrors(
        req,
        res,
        { email: ['This password reset token is invalid or has expired.'] },
        { email },
        `/reset-password/${token}`,
      );
      return;
    }

    store.updateUser(user.id, { passwordHash: bcrypt.hashSync(password, 10) });
    store.deleteResetToken(token);

    redirectWithStatus(req, res, '/login', 'Your password has been reset.');
  });

  // Logout
  router.post('/logout', requireAuth, (req, res) => {
    req.session.userId = undefined;
    redirectWithStatus(req, res, '/', 'Logged out.');
  });

  // Authenticated Post CRUD
  router.get('/posts/create', requireAuth, (_req, res) => {
    res.render('posts/create');
  });

  router.post('/posts', requireAuth, handlePhotoUpload('photo'), (req, res) => {
    const authUser = res.locals.authUser!;
    const type = String(req.body.type || '') as PostType;
    const title = String(req.body.title || '').trim();
    const description = String(req.body.description || '').trim();
    const location = String(req.body.location || '').trim() || null;
    const rawPrice = req.body.price !== undefined && req.body.price !== '' ? Number(req.body.price) : null;

    const oldInput = {
      type,
      title,
      description,
      location: location ?? '',
      price: req.body.price !== undefined ? String(req.body.price) : '',
    };

    const errors: Record<string, string[]> = {};
    if (type !== 'found_item' && type !== 'business_post') {
      errors.type = ['Please select a valid post type.'];
    }
    if (!title || title.length > 150) {
      errors.title = ['Title is required and must be 150 characters or fewer.'];
    }
    if (!description || description.length > 2500) {
      errors.description = ['Description is required and must be 2500 characters or fewer.'];
    }
    if (rawPrice !== null && (Number.isNaN(rawPrice) || rawPrice < 0)) {
      errors.price = ['Price must be a positive number.'];
    }

    if (Object.keys(errors).length > 0) {
      redirectBackWithErrors(req, res, errors, oldInput, '/posts/create');
      return;
    }

    let photoPath: string | null = null;
    if (req.file) {
      photoPath = storeUploadedPhoto(req.file);
    }

    const post = store.createPost({
      user_id: authUser.id,
      type,
      title,
      description,
      price: type === 'business_post' ? rawPrice : null,
      location,
      photo_path: photoPath,
    });

    redirectWithStatus(req, res, `/posts/${post.id}`, 'Post published on Uni Konet!');
  });

  router.get('/posts/:id/edit', requireAuth, (req, res) => {
    const post = store.findPostById(Number(req.params.id));
    if (!post) {
      res.status(404).send('Post not found');
      return;
    }
    if (post.user_id !== res.locals.authUser!.id) {
      res.status(403).send('Forbidden');
      return;
    }

    res.render('posts/edit', { post });
  });

  const updatePostHandler = (req: Request, res: Response): void => {
    const post = store.findPostById(Number(req.params.id));
    if (!post) {
      res.status(404).send('Post not found');
      return;
    }
    if (post.user_id !== res.locals.authUser!.id) {
      res.status(403).send('Forbidden');
      return;
    }

    const type = String(req.body.type || '') as PostType;
    const title = String(req.body.title || '').trim();
    const description = String(req.body.description || '').trim();
    const location = String(req.body.location || '').trim() || null;
    const rawPrice = req.body.price !== undefined && req.body.price !== '' ? Number(req.body.price) : null;
    const removePhoto = req.body.remove_photo === '1' || req.body.remove_photo === 'true' || req.body.remove_photo === 'on';

    const oldInput = {
      type,
      title,
      description,
      location: location ?? '',
      price: req.body.price !== undefined ? String(req.body.price) : '',
      remove_photo: removePhoto ? '1' : '',
    };

    const errors: Record<string, string[]> = {};
    if (type !== 'found_item' && type !== 'business_post') {
      errors.type = ['Please select a valid post type.'];
    }
    if (!title || title.length > 150) {
      errors.title = ['Title is required and must be 150 characters or fewer.'];
    }
    if (!description || description.length > 2500) {
      errors.description = ['Description is required and must be 2500 characters or fewer.'];
    }
    if (rawPrice !== null && (Number.isNaN(rawPrice) || rawPrice < 0)) {
      errors.price = ['Price must be a positive number.'];
    }

    if (Object.keys(errors).length > 0) {
      redirectBackWithErrors(req, res, errors, oldInput, `/posts/${post.id}/edit`);
      return;
    }

    let photoPath = post.photo_path;
    if (req.file) {
      const newPath = storeUploadedPhoto(req.file);
      if (photoPath) store.deleteMedia(photoPath);
      photoPath = newPath;
    } else if (removePhoto) {
      if (photoPath) store.deleteMedia(photoPath);
      photoPath = null;
    }

    store.updatePost(post.id, {
      type,
      title,
      description,
      price: type === 'business_post' ? rawPrice : null,
      location,
      photo_path: photoPath,
    });

    redirectWithStatus(req, res, `/posts/${post.id}`, 'Post updated!');
  };

  router.patch('/posts/:id', requireAuth, handlePhotoUpload('photo'), updatePostHandler);
  router.post('/posts/:id', requireAuth, handlePhotoUpload('photo'), updatePostHandler);

  const toggleStatusHandler = (req: Request, res: Response): void => {
    const post = store.findPostById(Number(req.params.id));
    if (!post) {
      res.status(404).send('Post not found');
      return;
    }
    if (post.user_id !== res.locals.authUser!.id) {
      res.status(403).send('Forbidden');
      return;
    }

    const nextStatus: PostStatus = post.status === 'open' ? 'resolved' : 'open';
    store.updatePost(post.id, { status: nextStatus });

    redirectWithStatus(req, res, `/posts/${post.id}`, `Post marked as ${nextStatus}.`);
  };

  router.patch('/posts/:id/status', requireAuth, toggleStatusHandler);
  router.post('/posts/:id/status', requireAuth, toggleStatusHandler);

  const destroyPostHandler = (req: Request, res: Response): void => {
    const post = store.findPostById(Number(req.params.id));
    if (!post) {
      res.status(404).send('Post not found');
      return;
    }
    if (post.user_id !== res.locals.authUser!.id) {
      res.status(403).send('Forbidden');
      return;
    }

    if (post.photo_path) {
      store.deleteMedia(post.photo_path);
    }
    store.deletePost(post.id);

    redirectWithStatus(req, res, '/', 'Post deleted.');
  };

  router.delete('/posts/:id', requireAuth, destroyPostHandler);

  // Profile routes
  router.get('/profile', requireAuth, (_req, res) => {
    const authUser = res.locals.authUser!;
    const userPosts = store.getPostsByUser(authUser.id);

    res.render('campus/profile', {
      user: {
        ...authUser,
        posts: userPosts,
      },
    });
  });

  const updateProfileHandler = (req: Request, res: Response): void => {
    const authUser = res.locals.authUser!;
    const name = String(req.body.name || '').trim();
    const username = String(req.body.username || '').trim();
    const department = String(req.body.department || '').trim() || null;
    const level = String(req.body.level || '').trim() || null;
    const whatsapp = String(req.body.whatsapp || '').trim() || null;

    const oldInput = {
      name,
      username,
      department: department ?? '',
      level: level ?? '',
      whatsapp: whatsapp ?? '',
    };

    const errors: Record<string, string[]> = {};
    if (!name || name.length > 120) {
      errors.name = ['Name is required and must be 120 characters or fewer.'];
    }
    if (!username || username.length > 50 || !/^[a-zA-Z0-9_-]+$/.test(username)) {
      errors.username = [
        'Username may only contain letters, numbers, dashes, and underscores.',
      ];
    } else {
      const existing = store.findUserByUsername(username);
      if (existing && existing.id !== authUser.id) {
        errors.username = ['The username has already been taken.'];
      }
    }

    if (Object.keys(errors).length > 0) {
      redirectBackWithErrors(req, res, errors, oldInput, '/profile');
      return;
    }

    store.updateUser(authUser.id, {
      name,
      username,
      department,
      level,
      whatsapp,
    });

    redirectWithStatus(req, res, '/profile', 'Profile updated!');
  };

  router.patch('/profile', requireAuth, updateProfileHandler);
  router.post('/profile', requireAuth, updateProfileHandler);

  // Admin routes
  router.get('/admin', requireAdmin, (_req, res) => {
    const stats = store.stats();
    const posts = store.getAllPosts();
    const users = store.getAllUsers();

    res.render('admin/index', { stats, posts, users });
  });

  router.delete('/admin/posts/:id', requireAdmin, (req, res) => {
    const post = store.findPostById(Number(req.params.id));
    if (post) {
      if (post.photo_path) store.deleteMedia(post.photo_path);
      store.deletePost(post.id);
    }
    redirectWithStatus(req, res, '/admin', 'Post deleted.');
  });

  // Public post detail (must be after /posts/create and /posts/:id/edit)
  router.get('/posts/:id', (req, res) => {
    const id = Number(req.params.id);
    if (!Number.isInteger(id) || id <= 0) {
      res.status(404).send('Post not found');
      return;
    }
    const post = withUser(store.findPostById(id));
    if (!post) {
      res.status(404).send('Post not found');
      return;
    }

    res.render('posts/show', { post });
  });

  return router;
}
