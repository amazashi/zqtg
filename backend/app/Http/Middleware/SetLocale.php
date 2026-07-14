<?php

namespace App\Http\Middleware;

use App\Support\Locale;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale');

        if (!in_array($locale, Locale::supported(), true)) {
            $locale = config('app.locale', Locale::ZH);
            if (!in_array($locale, Locale::supported(), true)) {
                $locale = Locale::ZH;
            }
        }

        App::setLocale($locale);

        // 便于 Blade 使用
        view()->share('locale', Locale::current());
        view()->share('isEn', Locale::isEnglish());

        return $next($request);
    }
}
