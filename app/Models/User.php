<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'is_active',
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
            'is_active' => 'boolean',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function hasRole(string ...$roles): bool
    {
        return $this->role()
            ->whereIn('slug', $roles)
            ->exists();
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isEditor(): bool
    {
        return $this->hasRole('editor');
    }

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'author_id');
    }

    public function articleRevisions(): HasMany
    {
        return $this->hasMany(ArticleRevision::class);
    }

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (!$user->role_id) {
                $memberRoleId = Role::where('slug', 'member')->value('id');

                if ($memberRoleId) {
                    $user->role_id = $memberRoleId;
                }
            }
        });
    }

    public function communityPosts(): HasMany
    {
        return $this->hasMany(CommunityPost::class);
    }

    public function communityComments(): HasMany
    {
        return $this->hasMany(CommunityComment::class);
    }

    public function communityReactions(): HasMany
    {
        return $this->hasMany(CommunityReaction::class);
    }

    public function communityReports(): HasMany
    {
        return $this->hasMany(CommunityReport::class);
    }
}
