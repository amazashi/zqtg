<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteConfig extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'k';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['k', 'v'];

    public static function getValue(string $key, $default = null)
    {
        $all = static::allCached();
        return $all[$key] ?? $default;
    }

    public static function setValue(string $key, $value): void
    {
        static::updateOrCreate(['k' => $key], ['v' => $value]);
        Cache::forget('site_configs');
    }

    public static function allCached(): array
    {
        return Cache::remember('site_configs', 3600, function () {
            return static::query()->pluck('v', 'k')->toArray();
        });
    }

    public static function setMany(array $pairs): void
    {
        foreach ($pairs as $k => $v) {
            static::updateOrCreate(['k' => $k], ['v' => $v]);
        }
        Cache::forget('site_configs');
    }
}
