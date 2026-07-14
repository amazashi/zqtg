<?php

namespace App\Support;

/**
 * 子路径部署辅助（如 APP_URL=http://ip/qztg）
 */
class Url
{
    /** 应用路径前缀，例如 /qztg；根部署时为空字符串 */
    public static function prefix(): string
    {
        $path = parse_url((string) config('app.url'), PHP_URL_PATH) ?: '';
        $path = rtrim($path, '/');
        return $path === '' ? '' : $path;
    }

    /**
     * 把站内相对路径补上子路径前缀。
     * 外链 http(s):// 与 # 原样返回。
     */
    public static function to(?string $path): string
    {
        if ($path === null || $path === '') {
            return self::prefix() ?: '/';
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'mailto:') || str_starts_with($path, 'tel:')) {
            return $path;
        }

        if ($path === '#') {
            return '#';
        }

        $prefix = self::prefix();
        if ($prefix === '') {
            return str_starts_with($path, '/') ? $path : '/'.$path;
        }

        // 已带前缀
        if ($path === $prefix || str_starts_with($path, $prefix.'/')) {
            return $path;
        }

        if (! str_starts_with($path, '/')) {
            $path = '/'.$path;
        }

        return $prefix.$path;
    }
}
