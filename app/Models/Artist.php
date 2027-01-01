<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Concerns\HasMedia;

class Artist extends Model
{
    use SoftDeletes;
    use HasMedia;

    public const TYPE_SOLO = 'solo';
    public const TYPE_GROUP = 'group';
    public const TYPE_COLLECTIVE = 'collective';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        'author_id',
        'name',
        'slug',
        'subtitle',
        'type',
        'biography',
        'genres',
        'profile_image',
        'profile_image_alt',
        'cover_image',
        'cover_image_alt',
        'city',
        'region',
        'country',
        'website',
        'social_links',
        'status',
        'published_at',
        'is_featured',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'genres' => 'array',
            'social_links' => 'array',
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'views_count' => 'integer',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Types et statuts
    |--------------------------------------------------------------------------
    */

    public static function types(): array
    {
        return [
            self::TYPE_SOLO => 'Artiste solo',
            self::TYPE_GROUP => 'Groupe',
            self::TYPE_COLLECTIVE => 'Collectif',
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

    /*
    |--------------------------------------------------------------------------
    | Auteur
    |--------------------------------------------------------------------------
    */

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Albums et collaborations
    |--------------------------------------------------------------------------
    */

    public function albums(): BelongsToMany
    {
        return $this->belongsToMany(Album::class)
            ->withPivot([
                'role',
                'is_primary',
                'sort_order',
            ])
            ->withTimestamps()
            ->orderByPivot('sort_order');
    }

    public function publishedAlbums(): BelongsToMany
    {
        return $this->albums()
            ->where('albums.status', Album::STATUS_PUBLISHED)
            ->whereNotNull('albums.published_at')
            ->where('albums.published_at', '<=', now());
    }

    /*
    |--------------------------------------------------------------------------
    | Genres musicaux
    |--------------------------------------------------------------------------
    */

    public function genresRelation(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class)
            ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | Membres des groupes
    |--------------------------------------------------------------------------
    */

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(
            Artist::class,
            'artist_members',
            'group_id',
            'member_id'
        )
            ->withPivot([
                'role',
                'instrument',
                'joined_at',
                'left_at',
                'is_current',
                'sort_order',
                'notes',
            ])
            ->withTimestamps()
            ->orderByPivot('sort_order');
    }

    public function currentMembers(): BelongsToMany
    {
        return $this->members()
            ->wherePivot('is_current', true);
    }

    public function previousMembers(): BelongsToMany
    {
        return $this->members()
            ->wherePivot('is_current', false);
    }

    /*
    |--------------------------------------------------------------------------
    | Groupes auxquels appartient un artiste
    |--------------------------------------------------------------------------
    */

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(
            Artist::class,
            'artist_members',
            'member_id',
            'group_id'
        )
            ->withPivot([
                'role',
                'instrument',
                'joined_at',
                'left_at',
                'is_current',
                'sort_order',
                'notes',
            ])
            ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | Publication
    |--------------------------------------------------------------------------
    */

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

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED
            && $this->published_at !== null
            && $this->published_at->lte(now());
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(ArtistMembership::class, 'group_id')
            ->orderBy('sort_order');
    }

    public function groupMemberships(): HasMany
    {
        return $this->hasMany(ArtistMembership::class, 'member_id');
    }
}
