<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberProfile extends Model
{
    protected $fillable = [
        'user_id',
        'username',
        'display_name',
        'biography',
        'avatar_path',
        'website',
        'social_links',
        'is_public',
    ];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
            'is_public' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
