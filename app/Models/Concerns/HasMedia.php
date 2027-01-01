<?php

namespace App\Models\Concerns;

use App\Models\Media;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasMedia
{
    /**
     * Tous les médias associés à ce contenu.
     */
    public function media(): MorphToMany
    {
        return $this->morphToMany(
            Media::class,
            'mediable',
            'mediables',
            'mediable_id',
            'media_id'
        )
            ->withPivot([
                'collection_name',
                'sort_order',
                'alt_text_override',
                'is_featured',
            ])
            ->withTimestamps()
            ->orderByPivot('sort_order');
    }

    /**
     * Médias appartenant à une collection précise.
     */
    public function mediaCollection(string $collection): MorphToMany
    {
        return $this->media()->wherePivot('collection_name', $collection);
    }

    /**
     * Image principale du contenu.
     */
    public function featuredMedia(): MorphToMany
    {
        return $this->media()->wherePivot('is_featured', true);
    }
}
