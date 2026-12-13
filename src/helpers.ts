import { User, UserView } from './types.js';

export function getInitials(user: Pick<User, 'name' | 'username'>): string {
  const source = (user.name || user.username || '').trim();
  if (!source) return 'U';
  const parts = source.split(/\s+/).slice(0, 2);
  const initials = parts.map((p) => p.charAt(0).toUpperCase()).join('');
  return initials || 'U';
}

export function toUserView(user: User, hasMedia: (path: string) => boolean): UserView {
  const avatarUrl =
    user.avatar_path && hasMedia(user.avatar_path)
      ? `/media/${user.avatar_path}`
      : null;

  return {
    id: user.id,
    name: user.name,
    username: user.username,
    email: user.email,
    department: user.department,
    level: user.level,
    whatsapp: user.whatsapp,
    avatar_path: user.avatar_path,
    avatar_url: avatarUrl,
    initials: getInitials(user),
    is_admin: user.is_admin,
    created_at: user.created_at,
  };
}

export function diffForHumans(date: Date | string | null | undefined): string {
  if (!date) return '';
  const d = date instanceof Date ? date : new Date(date);
  const seconds = Math.max(0, Math.floor((Date.now() - d.getTime()) / 1000));

  if (seconds < 60) return seconds <= 5 ? 'just now' : `${seconds} seconds ago`;
  const minutes = Math.floor(seconds / 60);
  if (minutes < 60) return minutes === 1 ? '1 minute ago' : `${minutes} minutes ago`;
  const hours = Math.floor(minutes / 60);
  if (hours < 24) return hours === 1 ? '1 hour ago' : `${hours} hours ago`;
  const days = Math.floor(hours / 24);
  if (days < 30) return days === 1 ? '1 day ago' : `${days} days ago`;
  const months = Math.floor(days / 30);
  if (months < 12) return months === 1 ? '1 month ago' : `${months} months ago`;
  const years = Math.floor(months / 12);
  return years === 1 ? '1 year ago' : `${years} years ago`;
}

export function formatPrice(price: number | null | undefined): string {
  if (price === null || price === undefined || Number.isNaN(Number(price))) return '';
  return Number(price).toLocaleString('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  });
}

export function limitText(text: string, limit = 145): string {
  if (!text) return '';
  if (text.length <= limit) return text;
  return text.slice(0, limit).trimEnd() + '...';
}

export function digitsOnly(value: string | null | undefined): string {
  if (!value) return '';
  return value.replace(/\D+/g, '');
}

export function ucfirst(value: string): string {
  if (!value) return '';
  return value.charAt(0).toUpperCase() + value.slice(1);
}
