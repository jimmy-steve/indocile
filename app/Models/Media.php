<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use SoftDeletes;
    protected $table = 'medias';

    protected $fillable = [
        'title',
        'original_name',
        'file_name',
        'disk',
        'path',
        'mime_type',
        'extension',
        'size',
        'width',
        'height',
        'alt_text',
        'description',
        'uploaded_by',
        'is_archived',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
            'is_archived' => 'boolean',
            'metadata' => 'array',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            MediaCategory::class,
            'media_category',
            'media_id',
            'media_category_id'
        )->withTimestamps();
    }

    public function articles(): MorphToMany
    {
        return $this->morphedByMany(
            Article::class,
            'mediable',
            'mediables',
            'media_id',
            'mediable_id'
        )->withPivot([
            'collection_name',
            'sort_order',
            'alt_text_override',
            'is_featured',
        ])->withTimestamps();
    }

    public function artists(): MorphToMany
    {
        return $this->morphedByMany(
            Artist::class,
            'mediable',
            'mediables',
            'media_id',
            'mediable_id'
        )->withTimestamps();
    }

    public function albums(): MorphToMany
    {
        return $this->morphedByMany(
            Album::class,
            'mediable',
            'mediables',
            'media_id',
            'mediable_id'
        )->withTimestamps();
    }

    public function events(): MorphToMany
    {
        return $this->morphedByMany(
            Event::class,
            'mediable',
            'mediables',
            'media_id',
            'mediable_id'
        )->withTimestamps();
    }

    public function fanzines(): MorphToMany
    {
        return $this->morphedByMany(
            Fanzine::class,
            'mediable',
            'mediables',
            'media_id',
            'mediable_id'
        )->withTimestamps();
    }

    public function directoryEntries(): MorphToMany
    {
        return $this->morphedByMany(
            DirectoryEntry::class,
            'mediable',
            'mediables',
            'media_id',
            'mediable_id'
        )->withTimestamps();
    }

    public function communityPosts(): MorphToMany
    {
        return $this->morphedByMany(
            CommunityPost::class,
            'mediable',
            'mediables',
            'media_id',
            'mediable_id'
        )->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at')
            ->where('is_archived', false);
    }

    public function scopeImages($query)
    {
        return $query->where('mime_type', 'like', 'image/%');
    }

    public function scopeVideos($query)
    {
        return $query->where('mime_type', 'like', 'video/%');
    }

    public function scopeAudios($query)
    {
        return $query->where('mime_type', 'like', 'audio/%');
    }

    public function scopeDocuments($query)
    {
        return $query->whereIn('mime_type', [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'text/plain',
        ]);
    }

    public function scopeArchived($query)
    {
        return $query->where('is_archived', true);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function getUrlAttribute(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = (int) $this->size;

        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' Go';
        }

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' Mo';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' Ko';
        }

        return $bytes . ' octets';
    }

    public function getIsImageAttribute(): bool
    {
        return str_starts_with((string) $this->mime_type, 'image/');
    }

    public function getIsVideoAttribute(): bool
    {
        return str_starts_with((string) $this->mime_type, 'video/');
    }

    public function getIsAudioAttribute(): bool
    {
        return str_starts_with((string) $this->mime_type, 'audio/');
    }

    public function getIsDocumentAttribute(): bool
    {
        return str_starts_with((string) $this->mime_type, 'application/')
            || str_starts_with((string) $this->mime_type, 'text/');
    }
}
