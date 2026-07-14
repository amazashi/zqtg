<!DOCTYPE html>
<html lang="{{ $isEn ?? false ? 'en' : 'zh-CN' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    @php
        $mediaUrl = function (?string $path, string $fallback = '') {
            $path = $path ?: $fallback;
            if (!$path) return '';
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:')) {
                return $path;
            }
            return asset(ltrim($path, '/'));
        };
        $siteName = \App\Support\Locale::config($siteConfig, 'site_name', __('site.school_portal'));
        $siteNameEn = $siteConfig['site_name_en'] ?? '';
        $motto = \App\Support\Locale::config($siteConfig, 'motto', '');
        $logo = $siteConfig['logo'] ?? '/static/images/logo.png';
        // 顶栏品牌横幅（校名大图），优先 brand_banner，其次 header_bg，默认 top.jpg
        $brandBanner = $siteConfig['brand_banner'] ?? ($siteConfig['header_bg'] ?? '/static/images/top.jpg');
        $headerBg = $mediaUrl($siteConfig['header_bg'] ?? null, '/static/images/top.jpg');
        $pageBanner = $mediaUrl($siteConfig['page_banner'] ?? null, $siteConfig['header_bg'] ?? '/static/images/top.jpg');
        $seoKw = \App\Support\Locale::config($siteConfig, 'seo_keywords', $siteName);
        $seoDesc = \App\Support\Locale::config($siteConfig, 'seo_desc', $siteName);
        $address = \App\Support\Locale::config($siteConfig, 'address', '');
        $organizer = \App\Support\Locale::config($siteConfig, 'organizer', $siteName);
        $techSupport = \App\Support\Locale::config($siteConfig, 'tech_support', '');
    @endphp
    <meta name="keywords" content="{{ $seoKw }}">
    <meta name="description" content="{{ $seoDesc }}">
    <title>@yield('title', $siteName)</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        :root {
            --primary: {{ $siteConfig['theme_primary'] ?? '#9b1b1b' }};
            --primary-dark: {{ $siteConfig['theme_primary_dark'] ?? '#7a1212' }};
            --secondary: {{ $siteConfig['theme_secondary'] ?? '#6b1414' }};
            --secondary-soft: {{ $siteConfig['theme_secondary_soft'] ?? '#b32626' }};
            --accent: {{ $siteConfig['theme_accent'] ?? '#c9a227' }};
            --header-bg: url('{{ $headerBg }}');
            --page-banner-bg: url('{{ $pageBanner }}');
        }
    </style>
    @stack('head')
</head>
<body class="@yield('body_class')">

<a class="skip-link" href="#mainContent">Skip</a>

<header class="site-shell">
    <div class="shell-top">
        <div class="wrap shell-top-inner">
            <div class="shell-meta">
                @if($motto)
                    <span class="shell-motto">{{ $motto }}</span>
                @endif
                @if($address !== '')
                    <span class="shell-dot">·</span>
                    <span>{{ $address }}</span>
                @endif
            </div>
            <div class="shell-actions">
                <div class="lang-switch" role="group" aria-label="language">
                    <a href="{{ route('lang.switch', 'zh') }}" class="{{ empty($isEn) ? 'on' : '' }}">{{ __('site.lang_zh') }}</a>
                    <a href="{{ route('lang.switch', 'en') }}" class="{{ !empty($isEn) ? 'on' : '' }}">{{ __('site.lang_en') }}</a>
                </div>
                @if(!empty($siteConfig['office_url']) && $siteConfig['office_url'] !== '#')
                    <a class="shell-link" href="{{ $siteConfig['office_url'] }}" target="_blank">{{ __('site.office_platform') }}</a>
                @endif
                <a class="shell-link" href="{{ route('admin.login') }}">{{ __('site.site_login') }}</a>
            </div>
        </div>
    </div>

    <div class="shell-main">
        {{-- 与内容区 .wrap 同宽，整图完整显示 --}}
        <div class="wrap shell-main-inner">
            <a class="shell-banner-link" href="{{ route('home') }}" aria-label="{{ $siteName }}">
                <img
                    class="shell-banner-img"
                    src="{{ $mediaUrl($brandBanner, '/static/images/top.jpg') }}"
                    alt="{{ $siteName }}"
                >
            </a>
            <div class="shell-main-tools">
                <button class="nav-burger" id="navToggle" type="button" aria-label="menu" aria-expanded="false">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </div>

    <nav class="shell-nav" id="mainNav" aria-label="primary">
        <div class="wrap">
            <ul class="nav-rail">
                <li class="{{ request()->routeIs('home') ? 'on' : '' }}">
                    <a href="{{ route('home') }}">{{ __('site.home') }}</a>
                </li>
                @foreach($navChannels as $nav)
                    <li class="{{ request()->is('channel/'.($nav->slug ?: $nav->id)) ? 'on' : '' }}">
                        <a href="{{ $nav->url() }}" @if($nav->type === 4) target="_blank" @endif>{{ $nav->displayName() }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
    </nav>
</header>

@yield('banner')

<main class="page-body" id="mainContent">
    @yield('content')
</main>

<footer class="site-foot">
    <div class="wrap foot-grid">
        <div class="foot-brand">
            @if(!empty($logo))
                <img src="{{ $mediaUrl($logo) }}" alt="">
            @endif
            <div>
                <strong>{{ $siteName }}</strong>
                @if($motto)<p>{{ $motto }}</p>@endif
            </div>
        </div>
        <div class="foot-cols">
            <div>
                <h4>{{ __('site.organizer') }}</h4>
                <p>{{ $organizer }}</p>
                @if(!empty($siteConfig['icp']))
                    <p><a href="https://beian.miit.gov.cn/" target="_blank" rel="noopener">{{ $siteConfig['icp'] }}</a></p>
                @endif
            </div>
            <div>
                <h4>{{ __('site.address') }}</h4>
                @if($address !== '')<p>{{ $address }}</p>@endif
                @if(!empty($siteConfig['phone']))<p>{{ __('site.phone') }}：{{ $siteConfig['phone'] }}</p>@endif
                @if(!empty($siteConfig['email']))<p>E-mail：{{ $siteConfig['email'] }}</p>@endif
            </div>
            <div>
                <h4>{{ __('site.tech_support') }}</h4>
                @if($techSupport !== '')<p>{{ $techSupport }}</p>@endif
                @if(!empty($siteConfig['qrcode']))
                    <img class="foot-qr" src="{{ $mediaUrl($siteConfig['qrcode']) }}" alt="QR">
                @endif
            </div>
        </div>
    </div>
    <div class="foot-bottom">
        <div class="wrap">© {{ date('Y') }} {{ $siteName }}</div>
    </div>
</footer>

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
