<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class FanzineContributor extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'email',
        'website',
        'avatar',
        'biography',
        'contributor_type',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function issues(): BelongsToMany
    {
        return $this->belongsToMany(
            FanzineIssue::class,
            'fanzine_issue_contributor'
        )->withPivot('role')->withTimestamps();
    }
}
