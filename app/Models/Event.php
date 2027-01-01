<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Concerns\HasMedia;

class Event extends Model
{
    use SoftDeletes;
    use HasMedia;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_ARCHIVED = 'archived';

    public const ADMISSION_FREE = 'free';
    public const ADMISSION_PAID = 'paid';
    public const ADMISSION_DONATION = 'donation';

    protected $fillable = [
        'author_id',
        'directory_entry_id',
        'name',
        'slug',
        'subtitle',
        'description',
        'poster',
        'cover_image',
        'cover_image_alt',
        'starts_at',
        'ends_at',
        'timezone',
        'is_all_day',
        'venue_name',
        'venue_address',
        'city',
        'region',
        'country',
        'admission_type',
        'price',
        'currency',
        'ticket_url',
        'website',
        'status',
        'is_featured',
        'published_at',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'published_at' => 'datetime',
            'is_all_day' => 'boolean',
            'is_featured' => 'boolean',
            'price' => 'decimal:2',
            'views_count' => 'integer',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(DirectoryEntry::class, 'directory_entry_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            EventCategory::class,
            'event_category',
            'event_id',
            'event_category_id'
        )->withTimestamps();
    }

    public function artists(): BelongsToMany
    {
        return $this->belongsToMany(
            Artist::class,
            'artist_event',
            'event_id',
            'artist_id'
        )
            ->withPivot(['role', 'sort_order'])
            ->withTimestamps()
            ->orderByPivot('sort_order');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_PUBLISHED)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('starts_at', '>=', now());
    }

    public function scopePast(Builder $query): Builder
    {
        return $query->where('ends_at', '<', now())
            ->orWhere(function ($subQuery) {
                $subQuery->whereNull('ends_at')
                    ->where('starts_at', '<', now());
            });
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (!$search) {
            return $query;
        }

        return $query->where(function ($subQuery) use ($search) {
            $subQuery
                ->where('name', 'like', "%{$search}%")
                ->orWhere('subtitle', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('venue_name', 'like', "%{$search}%")
                ->orWhere('city', 'like', "%{$search}%");
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED
            && $this->published_at !== null
            && $this->published_at->isPast();
    }

    public function isUpcoming(): bool
    {
        return $this->starts_at?->isFuture() ?? false;
    }

    public function getLocationNameAttribute(): string
    {
        return $this->venue_name
            ?: $this->venue?->name
            ?: 'Lieu à déterminer';
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT => 'Brouillon',
            self::STATUS_PUBLISHED => 'Publié',
            self::STATUS_CANCELLED => 'Annulé',
            self::STATUS_ARCHIVED => 'Archivé',
            default => 'Inconnu',
        };
    }
}
