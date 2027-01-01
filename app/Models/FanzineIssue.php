<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Concerns\HasMedia;
use App\Models\FanzineContributor;

class FanzineIssue extends Model
{
    use SoftDeletes;
    use HasMedia;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        'fanzine_id',
        'title',
        'issue_number',
        'volume_number',
        'slug',
        'description',
        'published_at',
        'cover_image',
        'cover_image_alt',
        'pdf_file',
        'page_count',
        'status',
        'is_free',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'issue_number' => 'integer',
            'volume_number' => 'integer',
            'page_count' => 'integer',
            'is_free' => 'boolean',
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

    public function fanzine(): BelongsTo
    {
        return $this->belongsTo(Fanzine::class);
    }

    // public function contributors(): BelongsToMany
    // {
    //     return $this->belongsToMany(
    //         FanzineContributor::class,
    //         'fanzine_issue_contributor'
    //     )->withPivot('role')->withTimestamps();
    // }

    public function contributors(): BelongsToMany
    {
        return $this->belongsToMany(
            FanzineContributor::class,
            'fanzine_issue_contributor',
            'fanzine_issue_id',
            'fanzine_contributor_id'
        )
            ->withPivot('role')
            ->withTimestamps();
    }

    public function scopePublished($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }
}
