# Uni Konet

Campus Lost & Found and Student Business Board — migrated to Node.js (Express + TypeScript + EJS) for AI Studio.

## Features

- **Campus Feed (`/`)**: Browse Lost & Found items and Student Business listings with keyword search and category filtering.
- **Post Management (`/posts/create`, `/posts/:id`, `/posts/:id/edit`)**: Create, edit, resolve/reopen, and delete campus posts with optional image uploads.
- **Student Accounts (`/register`, `/login`, `/profile`)**: Session-based authentication, profile editing, and WhatsApp contact integration (`wa.me`).
- **Admin Dashboard (`/admin`)**: Overview of registered users and posts with moderation delete controls.

## Running Locally

```bash
npm install
npm run dev
```

The server listens on `0.0.0.0:3000`.

### Seeded Demo Accounts (In-Memory)

- **Student**: `adolemichaelochoyama@gmail.com` / `password123`
- **Admin**: `admin@unikonet.local` / `password123`
