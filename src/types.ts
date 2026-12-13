import 'express-session';

export type PostType = 'found_item' | 'business_post';
export type PostStatus = 'open' | 'resolved';

export interface User {
  id: number;
  name: string;
  username: string;
  email: string;
  department: string | null;
  level: string | null;
  whatsapp: string | null;
  passwordHash: string;
  avatar_path: string | null;
  is_admin: boolean;
  created_at: Date;
  updated_at: Date;
}

export interface Post {
  id: number;
  user_id: number;
  type: PostType;
  title: string;
  description: string;
  price: number | null;
  location: string | null;
  status: PostStatus;
  photo_path: string | null;
  created_at: Date;
  updated_at: Date;
}

export interface PostWithUser extends Post {
  user: UserView | null;
}

export interface UserView {
  id: number;
  name: string;
  username: string;
  email: string;
  department: string | null;
  level: string | null;
  whatsapp: string | null;
  avatar_path: string | null;
  avatar_url: string | null;
  initials: string;
  is_admin: boolean;
  created_at: Date;
}

export interface MediaFile {
  buffer: Buffer;
  mimetype: string;
  originalName: string;
}

export interface PasswordResetToken {
  email: string;
  token: string;
  expiresAt: number;
}

declare module 'express-session' {
  interface SessionData {
    userId?: number;
    flashStatus?: string;
    flashErrors?: Record<string, string[]>;
    flashOld?: Record<string, string>;
  }
}
