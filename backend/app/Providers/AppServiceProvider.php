<?php

namespace App\Providers;

use App\Models\Channel;
use App\Models\SiteConfig;
use App\Support\Locale;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // 子路径部署：根据 APP_URL 强制根地址（含 /qztg）
        $appUrl = (string) config('app.url');
        if ($appUrl !== '') {
            URL::forceRootUrl(rtrim($appUrl, '/'));
            $scheme = parse_url($appUrl, PHP_URL_SCHEME);
            if (in_array($scheme, ['http', 'https'], true)) {
                URL::forceScheme($scheme);
            }
        }

        Paginator::useBootstrapFive();

        View::composer(['layouts.app', 'layouts.admin', 'admin.login'], function ($view) {
            $view->with('siteConfig', SiteConfig::allCached());
            $view->with('isEn', Locale::isEn());
        });

        View::composer('layouts.app', function ($view) {
            $view->with('navChannels', Channel::nav()->get());
        });
    }
}
