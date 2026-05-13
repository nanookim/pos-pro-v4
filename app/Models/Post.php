<?php
// app/Models/Post.php

namespace App\Models;

use App\Models\Concerns\HasSlug;       // Custom trait
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory, SoftDeletes, HasSlug;

    // Explicit fillable (jangan gunakan $guarded = [])
    protected $fillable = [
        'user_id', 'title', 'slug', 'excerpt',
        'content', 'status', 'featured_image', 'published_at',
    ];

    // Type casting otomatis
    protected $casts = [
        'published_at' => 'datetime',
        'status'       => PostStatus::class,  // PHP 8.3 Enum
    ];

    // Selalu sembunyikan field sensitif
    protected $hidden = [];

    // ========== RELATIONS ==========

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->withTimestamps();
    }

    // ========== SCOPES ==========

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', PostStatus::Published)
                     ->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $query->when(
            $filters['search'] ?? null,
            fn($q, $search) => $q->whereFullText(['title', 'content'], $search)
        );

        $query->when(
            $filters['status'] ?? null,
            fn($q, $status) => $q->where('status', $status)
        );

        $query->when(
            $filters['tag'] ?? null,
            fn($q, $tag) => $q->whereHas(
                'tags', fn($q) => $q->where('slug', $tag)
            )
        );

        return $query;
    }

    // ========== ACCESSORS ==========

    public function getReadTimeAttribute(): int
    {
        return (int) ceil(str_word_count(strip_tags($this->content)) / 200);
    }
}