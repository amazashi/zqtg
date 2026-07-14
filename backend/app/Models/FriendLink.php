<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FriendLink extends Model
{
    protected $fillable = ['group_code', 'title', 'title_en', 'url', 'logo', 'sort', 'status'];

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
        return $query->where('status', true)->orderBy('sort')->orderBy('id');
    }

    public function scopeOfGroup($query, string $group)
    {
        return $query->where('group_code', $group);
    }

    public static function groupLabels(): array
    {
        $groups = __('site.friend_groups');
        if (is_array($groups)) {
            return $groups;
        }
        return [
            'central' => '—— 中央、省教育网站 ——',
            'city' => '—— 市、辖区教育网站 ——',
            'resource' => '—— 教育资源网站 ——',
            'school' => '—— 兄弟学校网站 ——',
            'other' => '—— 其他推荐网站 ——',
            'image' => '图片友情链接',
        ];
    }
}
