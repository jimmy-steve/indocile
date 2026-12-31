<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArtistMembership extends Model
{
    protected $table = 'artist_members';

    protected $fillable = [
        'group_id',
        'member_id',
        'role',
        'instrument',
        'joined_at',
        'left_at',
        'is_current',
        'sort_order',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'joined_at' => 'date',
            'left_at' => 'date',
            'is_current' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Artist::class, 'group_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Artist::class, 'member_id');
    }
}
