<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Track extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'album_id',
        'title',
        'track_number',
        'disc_number',
        'duration_seconds',
        'isrc',
        'audio_url',
        'external_url',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'track_number' => 'integer',
            'disc_number' => 'integer',
            'duration_seconds' => 'integer',
        ];
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }


    public function artists(): BelongsToMany
    {
        return $this->belongsToMany(
            Artist::class,
            'track_artist',
            'track_id',
            'artist_id'
        )
            ->withPivot([
                'role',
                'instrument',
                'credited_as',
                'sort_order',
            ])
            ->withTimestamps()
            ->orderByPivot('sort_order');
    }


    public function formattedDuration(): ?string
    {
        if ($this->duration_seconds === null) {
            return null;
        }

        $minutes = intdiv($this->duration_seconds, 60);
        $seconds = $this->duration_seconds % 60;

        return sprintf('%d:%02d', $minutes, $seconds);
    }
}
