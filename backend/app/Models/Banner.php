<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = ['title', 'title_en', 'image', 'link', 'position', 'sort', 'status'];

    protected $casts = [
        'status' => 'boolean',
        'sort' => 'integer',
    ];

    public function displayTitle(): string
    {
        return \App\Support\Locale::pick($this->title, $this->title_en);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true)->orderBy('sort')->orderByDesc('id');
    }

    public function scopeOfPosition($query, string $position)
    {
        return $query->where('position', $position);
    }

    public function imageUrl(): string
    {
        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }
        return asset(ltrim($this->image, '/'));
    }

    /** 链接（兼容 /qztg 子路径） */
    public function linkUrl(): string
    {
        return app_path_url($this->link ?: '#');
    }
}
