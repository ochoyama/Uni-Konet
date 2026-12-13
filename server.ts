import path from 'node:path';
import cookieParser from 'cookie-parser';
import express from 'express';
import session from 'express-session';
import { createRouter } from './src/routes.js';

const app = express();
const PORT = Number(process.env.PORT || 3000);
const HOST = '0.0.0.0';

app.set('trust proxy', 1);
app.set('view engine', 'ejs');
app.set('views', path.join(process.cwd(), 'views'));

// Static files (preserves public/css/unikonet.css, favicon.ico, robots.txt)
app.use(express.static(path.join(process.cwd(), 'public')));

// Body parsing
app.use(express.urlencoded({ extended: true }));
app.use(express.json());
app.use(cookieParser());

// Method override for HTML forms using hidden _method (PATCH / DELETE)
app.use((req, _res, next) => {
  if (req.method === 'POST' && req.body && typeof req.body._method === 'string') {
    const override = req.body._method.toUpperCase();
    if (override === 'PATCH' || override === 'DELETE' || override === 'PUT') {
      req.method = override;
    }
    delete req.body._method;
  }
  next();
});

// Shared MemoryStore supporting both HTTPS iframe cookies (SameSite=None; Secure) and HTTP localhost
const sessionStore = new session.MemoryStore();
const sessionSecret = process.env.SESSION_SECRET || 'unikonet-dev-session-secret';

const httpsSessionMiddleware = session({
  store: sessionStore,
  secret: sessionSecret,
  resave: false,
  saveUninitialized: false,
  proxy: true,
  cookie: {
    httpOnly: true,
    sameSite: 'none',
    secure: true,
    maxAge: 7 * 24 * 60 * 60 * 1000,
  },
});

const httpSessionMiddleware = session({
  store: sessionStore,
  secret: sessionSecret,
  resave: false,
  saveUninitialized: false,
  cookie: {
    httpOnly: true,
    sameSite: 'lax',
    secure: false,
    maxAge: 7 * 24 * 60 * 60 * 1000,
  },
});

app.use((req, res, next) => {
  const isHttps = req.secure || req.get('x-forwarded-proto') === 'https';
  if (isHttps) {
    httpsSessionMiddleware(req, res, next);
  } else {
    httpSessionMiddleware(req, res, next);
  }
});

app.use(createRouter());

app.listen(PORT, HOST, () => {
  console.log(`Uni Konet server running on http://${HOST}:${PORT}`);
});
