<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'avatar',
        'password',
        'role',
        'student_id',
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
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSantri(): bool
    {
        return $this->role === 'santri';
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get avatar URL or clean modern initial fallback (offline-ready, zero latency).
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }

        $name = trim($this->name ?? 'Admin');
        $words = preg_split('/\s+/', $name);
        $initials = '';
        if (count($words) >= 2) {
            $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        } else {
            $initials = strtoupper(substr($name, 0, 2));
        }

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="128" height="128" viewBox="0 0 128 128">'
             . '<defs><linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#059669"/><stop offset="100%" stop-color="#10b981"/></linearGradient></defs>'
             . '<rect width="128" height="128" rx="32" fill="url(#g)"/>'
             . '<text x="50%" y="54%" font-family="system-ui, -apple-system, sans-serif" font-weight="700" font-size="48" fill="#ffffff" dominant-baseline="middle" text-anchor="middle">' . htmlspecialchars($initials) . '</text>'
             . '</svg>';

        return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
    }
}
