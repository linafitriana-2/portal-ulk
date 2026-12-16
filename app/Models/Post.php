<?php

namespace App\Models;

use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'type',
    'title',
    'slug',
    'category',
    'badge',
    'variant',
    'author',
    'excerpt',
    'content',
    'image',
    'published_at',
    'is_published',
])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    public const TYPE_NEWS = 'news';

    public const TYPE_ANNOUNCEMENT = 'announcement';

    public const CATEGORIES = ['Akademik', 'Riset', 'Kerjasama', 'Kemahasiswaan'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeNews(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_NEWS);
    }

    public function scopeAnnouncements(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_ANNOUNCEMENT);
    }

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }
}
