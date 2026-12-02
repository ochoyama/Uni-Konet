<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'department',
        'level',
        'whatsapp',
        'password',
        'avatar_path',
        'is_admin',

    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean'
        ];
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function getAvatarUrlAttribute(): ?string
    {
        if ($this->avatar_path && Storage::disk('uploads')->exists($this->avatar_path)) {
            return route('media.show', ['path' => $this->avatar_path]);
        }

        return null;
    }

    public function getInitialsAttribute(): string
    {
        $source = trim((string) ($this->name ?: $this->username));
        if ($source === '') {
            return 'U';
        }

        $parts = preg_split('/\s+/', $source);
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= strtoupper(mb_substr($part, 0, 1));
        }

        return $initials ?: 'U';
    }
}