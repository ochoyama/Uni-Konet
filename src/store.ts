import bcrypt from 'bcryptjs';
import { MediaFile, PasswordResetToken, Post, PostStatus, PostType, User } from './types.js';

const users = new Map<number, User>();
const posts = new Map<number, Post>();
const mediaFiles = new Map<string, MediaFile>();
const resetTokens = new Map<string, PasswordResetToken>();

let nextUserId = 1;
let nextPostId = 1;

function seedInitialData(): void {
  if (users.size > 0) return;

  const now = new Date();
  const passwordHash = bcrypt.hashSync('password123', 10);

  const studentA: User = {
    id: nextUserId++,
    name: 'ochoyama',
    username: 'ochoyama001',
    email: 'adolemichaelochoyama@gmail.com',
    department: 'Computer Science',
    level: '400L',
    whatsapp: '08011112222',
    passwordHash,
    avatar_path: null,
    is_admin: false,
    created_at: new Date(now.getTime() - 1000 * 60 * 60 * 24 * 3),
    updated_at: now,
  };
  users.set(studentA.id, studentA);

  const adminUser: User = {
    id: nextUserId++,
    name: 'Campus Admin',
    username: 'unikonet_admin',
    email: 'admin@unikonet.local',
    department: 'Student Affairs',
    level: 'Staff',
    whatsapp: '08000000000',
    passwordHash,
    avatar_path: null,
    is_admin: true,
    created_at: new Date(now.getTime() - 1000 * 60 * 60 * 24 * 5),
    updated_at: now,
  };
  users.set(adminUser.id, adminUser);

  const seededPosts: Array<{
    user_id: number;
    type: PostType;
    title: string;
    description: string;
    price: number | null;
    location: string | null;
    status: PostStatus;
    hoursAgo: number;
  }> = [
    {
      user_id: studentA.id,
      type: 'found_item',
      title: 'Silver HP Laptop Charger',
      description:
        'Found near the back row of Lecture Hall B after the 2 PM class. Has a small blue sticker near the plug.',
      price: null,
      location: 'Lecture Hall B',
      status: 'open',
      hoursAgo: 18,
    },
    {
      user_id: studentA.id,
      type: 'found_item',
      title: 'Student ID Card & Keyring',
      description:
        'Picked up on the walkway outside the hostel cafeteria. Contact me with your full name and department to claim.',
      price: null,
      location: 'Hostel Cafeteria Walkway',
      status: 'open',
      hoursAgo: 12,
    },
    {
      user_id: studentA.id,
      type: 'business_post',
      title: 'Full-Stack Web & Coding Tutoring (1 Session)',
      description:
        'Hands-on debugging and project walkthrough for PHP, Laravel, Python, or SQLite.',
      price: 5000.0,
      location: 'Faculty of Science / ICT Hub',
      status: 'open',
      hoursAgo: 6,
    },
    {
      user_id: studentA.id,
      type: 'business_post',
      title: 'Meat Pie & Chapman Combo (Campus Bites)',
      description:
        'Warm freshly baked meat pie paired with chilled chapman for lecture breaks around the main library.',
      price: 1500.0,
      location: 'Faculty of Arts / Library Walk',
      status: 'open',
      hoursAgo: 2,
    },
  ];

  for (const item of seededPosts) {
    const createdAt = new Date(now.getTime() - item.hoursAgo * 60 * 60 * 1000);
    const post: Post = {
      id: nextPostId++,
      user_id: item.user_id,
      type: item.type,
      title: item.title,
      description: item.description,
      price: item.price,
      location: item.location,
      status: item.status,
      photo_path: null,
      created_at: createdAt,
      updated_at: createdAt,
    };
    posts.set(post.id, post);
  }
}

seedInitialData();

export const store = {
  getAllUsers(): User[] {
    return Array.from(users.values()).sort(
      (a, b) => b.created_at.getTime() - a.created_at.getTime(),
    );
  },

  findUserById(id: number): User | undefined {
    return users.get(id);
  },

  findUserByEmail(email: string): User | undefined {
    const normalized = email.trim().toLowerCase();
    for (const user of users.values()) {
      if (user.email.toLowerCase() === normalized) return user;
    }
    return undefined;
  },

  findUserByUsername(username: string): User | undefined {
    const normalized = username.trim().toLowerCase();
    for (const user of users.values()) {
      if (user.username.toLowerCase() === normalized) return user;
    }
    return undefined;
  },

  createUser(input: {
    name: string;
    username: string;
    email: string;
    department: string | null;
    level: string | null;
    whatsapp: string | null;
    password: string;
  }): User {
    const now = new Date();
    const user: User = {
      id: nextUserId++,
      name: input.name,
      username: input.username,
      email: input.email,
      department: input.department,
      level: input.level,
      whatsapp: input.whatsapp,
      passwordHash: bcrypt.hashSync(input.password, 10),
      avatar_path: null,
      is_admin: false,
      created_at: now,
      updated_at: now,
    };
    users.set(user.id, user);
    return user;
  },

  updateUser(
    id: number,
    patch: Partial<
      Pick<
        User,
        'name' | 'username' | 'email' | 'department' | 'level' | 'whatsapp' | 'avatar_path' | 'passwordHash'
      >
    >,
  ): User | undefined {
    const user = users.get(id);
    if (!user) return undefined;
    Object.assign(user, patch, { updated_at: new Date() });
    return user;
  },

  getAllPosts(filters?: { type?: string; search?: string }): Post[] {
    let list = Array.from(posts.values());

    if (filters?.type && (filters.type === 'found_item' || filters.type === 'business_post')) {
      list = list.filter((p) => p.type === filters.type);
    }

    if (filters?.search && filters.search.trim() !== '') {
      const term = filters.search.trim().toLowerCase();
      list = list.filter(
        (p) =>
          p.title.toLowerCase().includes(term) ||
          p.description.toLowerCase().includes(term) ||
          (p.location && p.location.toLowerCase().includes(term)),
      );
    }

    return list.sort((a, b) => b.created_at.getTime() - a.created_at.getTime());
  },

  getPostsByUser(userId: number): Post[] {
    return Array.from(posts.values())
      .filter((p) => p.user_id === userId)
      .sort((a, b) => b.created_at.getTime() - a.created_at.getTime());
  },

  findPostById(id: number): Post | undefined {
    return posts.get(id);
  },

  createPost(input: {
    user_id: number;
    type: PostType;
    title: string;
    description: string;
    price: number | null;
    location: string | null;
    photo_path: string | null;
  }): Post {
    const now = new Date();
    const post: Post = {
      id: nextPostId++,
      user_id: input.user_id,
      type: input.type,
      title: input.title,
      description: input.description,
      price: input.price,
      location: input.location,
      status: 'open',
      photo_path: input.photo_path,
      created_at: now,
      updated_at: now,
    };
    posts.set(post.id, post);
    return post;
  },

  updatePost(
    id: number,
    patch: Partial<
      Pick<Post, 'type' | 'title' | 'description' | 'price' | 'location' | 'status' | 'photo_path'>
    >,
  ): Post | undefined {
    const post = posts.get(id);
    if (!post) return undefined;
    Object.assign(post, patch, { updated_at: new Date() });
    return post;
  },

  deletePost(id: number): boolean {
    return posts.delete(id);
  },

  saveMedia(key: string, file: MediaFile): void {
    mediaFiles.set(key, file);
  },

  getMedia(key: string): MediaFile | undefined {
    return mediaFiles.get(key);
  },

  hasMedia(key: string): boolean {
    return mediaFiles.has(key);
  },

  deleteMedia(key: string): void {
    mediaFiles.delete(key);
  },

  createResetToken(email: string, token: string): void {
    resetTokens.set(token, {
      email: email.trim().toLowerCase(),
      token,
      expiresAt: Date.now() + 60 * 60 * 1000,
    });
  },

  findResetToken(token: string): PasswordResetToken | undefined {
    const entry = resetTokens.get(token);
    if (!entry) return undefined;
    if (entry.expiresAt < Date.now()) {
      resetTokens.delete(token);
      return undefined;
    }
    return entry;
  },

  deleteResetToken(token: string): void {
    resetTokens.delete(token);
  },

  stats() {
    return {
      users_count: users.size,
      posts_count: posts.size,
    };
  },
};
