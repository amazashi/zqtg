<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Channel extends Model
{
    public const TYPE_OVERVIEW = 1;
    public const TYPE_LIST = 2;
    public const TYPE_SINGLE = 3;
    public const TYPE_LINK = 4;

    protected $fillable = [
        'parent_id', 'name', 'name_en', 'slug', 'type', 'template', 'sort',
        'is_nav', 'is_show', 'external_url', 'seo_title', 'seo_keywords', 'seo_desc',
    ];

    protected $casts = [
        'is_nav' => 'boolean',
        'is_show' => 'boolean',
        'type' => 'integer',
        'sort' => 'integer',
        'parent_id' => 'integer',
    ];

    public function displayName(): string
    {
        return \App\Support\Locale::pick($this->name, $this->name_en);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort')->orderBy('id');
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function publishedArticles(): HasMany
    {
        return $this->articles()
            ->where('status', Article::STATUS_PUBLISHED)
            ->orderByDesc('is_top')
            ->orderByDesc('published_at');
    }

    public function scopeVisible($query)
    {
        return $query->where('is_show', true);
    }

    public function scopeNav($query)
    {
        return $query->visible()->where('is_nav', true)->where('parent_id', 0)->orderBy('sort');
    }

    public function url(): string
    {
        if ($this->type === self::TYPE_LINK && $this->external_url) {
            return $this->external_url;
        }
        return route('channel.show', $this->slug ?: $this->id);
    }

    /**
     * 后台下拉：按树形缩进列出全部栏目，便于选择发文位置。
     * 返回 [['id'=>, 'label'=>, 'type'=>, 'disabled'=>], ...]
     */
    public static function optionsForSelect(): array
    {
        $all = static::orderBy('sort')->orderBy('id')->get();
        $typeLabels = [
            self::TYPE_OVERVIEW => '概览',
            self::TYPE_LIST => '列表',
            self::TYPE_SINGLE => '单页',
            self::TYPE_LINK => '外链',
        ];

        $walk = function (int $parentId, int $depth) use (&$walk, $all, $typeLabels): array {
            $rows = [];
            foreach ($all->where('parent_id', $parentId)->values() as $node) {
                $indent = $depth > 0 ? str_repeat('　', $depth) . '└ ' : '';
                $type = $typeLabels[$node->type] ?? ('类型' . $node->type);
                // 外链栏目不能挂文章；概览建议发到子栏目列表
                $disabled = $node->type === self::TYPE_LINK;
                $hint = $disabled ? '（不可发文）' : "〔{$type}〕";
                $rows[] = [
                    'id' => $node->id,
                    'label' => $indent . $node->name . ' ' . $hint,
                    'type' => $node->type,
                    'disabled' => $disabled,
                ];
                $rows = array_merge($rows, $walk((int) $node->id, $depth + 1));
            }
            return $rows;
        };

        return $walk(0, 0);
    }

    public static function tree(?int $parentId = 0): Collection
    {
        $all = static::visible()->orderBy('sort')->orderBy('id')->get();
        return static::buildTree($all, $parentId);
    }

    public static function buildTree(Collection $all, int $parentId = 0): Collection
    {
        return $all->where('parent_id', $parentId)->values()->map(function (Channel $node) use ($all) {
            $node->setRelation('children', static::buildTree($all, $node->id));
            return $node;
        });
    }

    /** 面包屑：从根到当前 */
    public function breadcrumbs(): Collection
    {
        $crumbs = collect([$this]);
        $current = $this;
        $guard = 0;
        while ($current->parent_id && $guard++ < 20) {
            $parent = static::find($current->parent_id);
            if (!$parent) break;
            $crumbs->prepend($parent);
            $current = $parent;
        }
        return $crumbs;
    }

    /** 侧栏同级/子级菜单：取顶级祖先下的一级子栏目 */
    public function sidebarChannels(): Collection
    {
        $root = $this;
        $guard = 0;
        while ($root->parent_id && $guard++ < 20) {
            $parent = static::find($root->parent_id);
            if (!$parent || $parent->parent_id == 0 && $parent->is_nav) {
                // 若父是主导航节点，侧栏用该节点的子级
                if ($parent && $parent->is_nav) {
                    $root = $parent;
                }
                break;
            }
            $root = $parent;
        }
        // 若自身是主导航，侧栏显示自己的子级
        if ($this->is_nav || $root->is_nav) {
            $navRoot = $this->is_nav ? $this : $root;
            return static::visible()->where('parent_id', $navRoot->id)->orderBy('sort')->get();
        }
        // 否则显示同级
        return static::visible()->where('parent_id', $this->parent_id)->orderBy('sort')->get();
    }
}
