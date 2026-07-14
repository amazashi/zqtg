<?php

namespace App\Support;

class Locale
{
    public const ZH = 'zh_CN';
    public const EN = 'en';

    public static function supported(): array
    {
        return [self::ZH, self::EN];
    }

    public static function isEnglish(?string $locale = null): bool
    {
        $locale = $locale ?? app()->getLocale();
        return str_starts_with(strtolower($locale), 'en');
    }

    public static function current(): string
    {
        return self::isEnglish() ? self::EN : self::ZH;
    }

    public static function label(string $locale): string
    {
        return $locale === self::EN ? 'EN' : '中文';
    }

    /** 取双语字段：英文站优先英文字段，空则回退中文 */
    public static function pick(?string $zh, ?string $en): string
    {
        if (self::isEnglish()) {
            $en = trim((string) $en);
            if ($en !== '') {
                return $en;
            }
        }
        return (string) ($zh ?? '');
    }

    /** 站点配置：英文站读 key_en，否则读 key */
    public static function config(array $config, string $key, $default = ''): string
    {
        if (self::isEnglish()) {
            $enKey = $key.'_en';
            if (array_key_exists($enKey, $config) && trim((string) $config[$enKey]) !== '') {
                return (string) $config[$enKey];
            }
            // 通用后缀映射：site_name → site_name_en 已存在；motto → motto_en
            if (str_ends_with($key, '_en')) {
                return (string) ($config[$key] ?? $default);
            }
        }
        return (string) ($config[$key] ?? $default);
    }
}
