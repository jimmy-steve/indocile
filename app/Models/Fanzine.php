<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Concerns\HasMedia;

class Fanzine extends Model
{
    use SoftDeletes;
    use HasMedia;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        'author_id',
        'name',
        'slug',
        'subtitle',
        'description',
        'publisher',
        'website',
        'country',
        'language',
        'cover_image',
        'cover_image_alt',
        'status',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'views_count' => 'integer',
        ];
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_DRAFT => 'Brouillon',
            self::STATUS_PUBLISHED => 'Publié',
            self::STATUS_ARCHIVED => 'Archivé',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function issues(): HasMany
    {
        return $this->hasMany(FanzineIssue::class)
            ->orderByDesc('volume_number')
            ->orderByDesc('issue_number');
    }

    public function publishedIssues(): HasMany
    {
        return $this->issues()
            ->where('status', FanzineIssue::STATUS_PUBLISHED);
    }

    public function scopePublished($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
