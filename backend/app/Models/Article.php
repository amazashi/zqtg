<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    public const STATUS_DRAFT = 0;
    public const STATUS_PUBLISHED = 1;
    public const STATUS_OFFLINE = 2;

    protected $fillable = [
        'channel_id', 'title', 'title_en', 'subtitle', 'subtitle_en',
        'summary', 'summary_en', 'cover', 'content', 'content_en',
        'source', 'author', 'editor', 'external_url', 'is_top', 'is_slide',
        'is_banner', 'hits', 'status', 'published_at', 'created_by',
    ];

    // Laravel 10 使用 $casts 属性；casts() 方法是 Laravel 11+ 语法，在此不生效
    protected $casts = [
        'is_top' => 'boolean',
        'is_slide' => 'boolean',
        'is_banner' => 'boolean',
        'published_at' => 'datetime',
        'status' => 'integer',
        'hits' => 'integer',
    ];

    public function displayTitle(): string
    {
        return \App\Support\Locale::pick($this->title, $this->title_en);
    }

    public function displaySubtitle(): string
    {
        return \App\Support\Locale::pick($this->subtitle, $this->subtitle_en);
    }

    public function displaySummary(): string
    {
        return \App\Support\Locale::pick($this->summary, $this->summary_en);
    }

    public function displayContent(): string
    {
        return \App\Support\Locale::pick($this->content, $this->content_en);
    }

    public function channel(): BelongsTo
    {
        return $this->belongsTo(Channel::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function attaches(): HasMany
    {
        return $this->hasMany(ArticleAttach::class)->orderBy('sort');
    }

    public function scopePublished($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED)
            ->where(function ($q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function url(): string
    {
        if ($this->external_url) {
            return $this->external_url;
        }
        return route('article.show', $this->id);
    }

    public function isExternal(): bool
    {
        return !empty($this->external_url);
    }

    public function coverUrl(): ?string
    {
        if (!$this->cover) return null;
        if (str_starts_with($this->cover, 'http')) return $this->cover;
        return asset(ltrim($this->cover, '/'));
    }
}
