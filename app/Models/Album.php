<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Concerns\HasMedia;

class Album extends Model
{
    use SoftDeletes;
    use HasMedia;

    public const TYPE_ALBUM = 'album';
    public const TYPE_EP = 'ep';
    public const TYPE_SINGLE = 'single';
    public const TYPE_COMPILATION = 'compilation';
    public const TYPE_LIVE = 'live';
    public const TYPE_DEMO = 'demo';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        'author_id',
        'record_label_id',
        'title',
        'slug',
        'subtitle',
        'description',
        'type',
        'release_date',
        'catalog_number',
        'cover_image',
        'cover_image_alt',
        'format',
        'status',
        'published_at',
        'is_featured',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'views_count' => 'integer',
        ];
    }

    public static function types(): array
    {
        return [
            self::TYPE_ALBUM => 'Album',
            self::TYPE_EP => 'EP',
            self::TYPE_SINGLE => 'Single',
            self::TYPE_COMPILATION => 'Compilation',
            self::TYPE_LIVE => 'Album live',
            self::TYPE_DEMO => 'Démo',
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

    public function recordLabel(): BelongsTo
    {
        return $this->belongsTo(RecordLabel::class);
    }

    public function artists(): BelongsToMany
    {
        return $this->belongsToMany(Artist::class)
            ->withPivot([
                'role',
                'is_primary',
                'sort_order',
            ])
            ->withTimestamps()
            ->orderByPivot('sort_order');
    }

    public function primaryArtists(): BelongsToMany
    {
        return $this->artists()->wherePivot('is_primary', true);
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class)
            ->withTimestamps();
    }

    public function tracks(): HasMany
    {
        return $this->hasMany(Track::class)
            ->orderBy('disc_number')
            ->orderBy('track_number');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_PUBLISHED)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED
            && $this->published_at !== null
            && $this->published_at->lte(now());
    }
}
