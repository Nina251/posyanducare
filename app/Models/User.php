<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

/**
 * Admin & Kader.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property UserRole $role
 * @property int|null $posyandu_id
 * @property bool $is_active
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Hanya data profil. role, posyandu_id, is_active, last_login_at TIDAK fillable
     * (NFR-SEC-007) dan diisi eksplisit oleh service layer.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar_path',
    ];

    /** @var list<string> */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => UserRole::class,
            'posyandu_id' => 'integer',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'author_id');
    }

    public function scopeKader(Builder $query): Builder
    {
        return $query->where('role', UserRole::Kader->value);
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isKader(): bool
    {
        return $this->role === UserRole::Kader;
    }

    /** Akun boleh memakai area pengelola (BR-016, BR-005). */
    public function canAccessPanel(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        return $this->isAdmin() || ($this->isKader() && $this->posyandu_id !== null);
    }

    /** "SW" untuk "Sri Wahyuni". */
    public function initials(): string
    {
        return Str::of($this->name)->explode(' ')->filter()->take(2)
            ->map(fn (string $part) => Str::upper(Str::substr($part, 0, 1)))->implode('');
    }
}
