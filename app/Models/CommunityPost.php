<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Concerns\HasMedia;

class CommunityPost extends Model
{
    use SoftDeletes;
    use HasMedia;

    public const STATUS_PUBLISHED = 'published';
    public const STATUS_PENDING = 'pending';
    public const STATUS_HIDDEN = 'hidden';

    protected $fillable = [
        'community_room_id',
        'user_id',
        'title',
        'body',
        'image_path',
        'link_url',
        'status',
        'is_pinned',
        'allow_comments',
    ];

    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'allow_comments' => 'boolean',
        ];
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_PUBLISHED => 'Publié',
            self::STATUS_PENDING => 'En attente',
            self::STATUS_HIDDEN => 'Masqué',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(CommunityRoom::class, 'community_room_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(CommunityComment::class);
    }

    public function publishedComments(): HasMany
    {
        return $this->comments()->where('status', 'published');
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(CommunityReaction::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(CommunityReport::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopePinned($query)
    {
        return $query->where('is_pinned', true);
    }
}
