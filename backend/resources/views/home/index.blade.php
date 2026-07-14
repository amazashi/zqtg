@extends('layouts.app')

@section('body_class', 'is-home')
@section('title', \App\Support\Locale::config($siteConfig, 'site_name', __('site.school_portal')))

@section('banner')
@if(!empty($modules['hero']))
<section class="hero" id="homeBanner" aria-label="hero">
    <div class="hero-stage">
        @forelse($banners as $i => $b)
            <article class="hero-slide {{ $i === 0 ? 'active' : '' }}" style="background-image:url('{{ $b->imageUrl() }}')">
                <div class="hero-veil"></div>
                <div class="wrap hero-copy">
                    @if(method_exists($b, 'displayTitle') ? $b->displayTitle() : $b->title)
                        <p class="hero-kicker">{{ \App\Support\Locale::config($siteConfig, 'motto', __('site.school_portal')) }}</p>
                        <h2>{{ method_exists($b, 'displayTitle') ? $b->displayTitle() : $b->title }}</h2>
                    @else
                        <h2>{{ \App\Support\Locale::config($siteConfig, 'site_name', __('site.welcome')) }}</h2>
                    @endif
                    @if($b->link)
                        <a class="hero-cta" href="{{ $b->linkUrl() }}">{{ __('site.more') }}</a>
                    @endif
                </div>
                @if($b->link)
                    <a class="hero-hit" href="{{ $b->linkUrl() }}" aria-label="{{ method_exists($b, 'displayTitle') ? $b->displayTitle() : $b->title }}"></a>
                @endif
            </article>
        @empty
            <article class="hero-slide active hero-fallback">
                <div class="hero-veil"></div>
                <div class="wrap hero-copy">
                    <p class="hero-kicker">{{ \App\Support\Locale::config($siteConfig, 'motto', '') }}</p>
                    <h2>{{ \App\Support\Locale::config($siteConfig, 'site_name', __('site.welcome')) }}</h2>
                </div>
            </article>
        @endforelse
    </div>
    @if($banners->count() > 1)
        <div class="wrap hero-controls">
            <button class="hero-btn prev" type="button" aria-label="prev">‹</button>
            <div class="hero-dots">
                @foreach($banners as $i => $b)
                    <button type="button" class="{{ $i === 0 ? 'on' : '' }}" data-i="{{ $i }}" aria-label="slide {{ $i+1 }}"></button>
                @endforeach
            </div>
            <button class="hero-btn next" type="button" aria-label="next">›</button>
        </div>
    @endif
</section>
@endif
@endsection

@section('content')
@php
    $isEn = !empty($isEn);
    $focusList = $focus->isNotEmpty() ? $focus : $focusArticles;
    $lead = $focusList->first();
    $restFocus = $focusList->slice(1)->values();
    $aboutTitle = $isEn
        ? ($config['home_about_title_en'] ?? $config['home_about_title'] ?? 'About Us')
        : ($config['home_about_title'] ?? '学校简介');
    $aboutBody = $isEn
        ? ($config['home_about_body_en'] ?? $config['home_about_body'] ?? '')
        : ($config['home_about_body'] ?? '');
    $aboutLink = app_path_url($config['home_about_link'] ?? '/channel/xuexiao-jianjie');
    $advTitle = $isEn
        ? ($config['home_advantage_title_en'] ?? $config['home_advantage_title'] ?? 'Our Strengths')
        : ($config['home_advantage_title'] ?? '学校优势');
    $courseTitle = $isEn
        ? ($config['home_course_title_en'] ?? $config['home_course_title'] ?? 'Curriculum')
        : ($config['home_course_title'] ?? '课程设置');
@endphp

{{-- 学校简介 --}}
@if(!empty($modules['about']) && $aboutBody)
<section class="block wrap">
    <div class="about-panel card-surface">
        <div class="about-copy">
            <div class="block-head">
                <h2>{{ $aboutTitle }}</h2>
            </div>
            <p class="about-text">{{ $aboutBody }}</p>
            @if($aboutLink)
                <a class="hero-cta about-cta" href="{{ $aboutLink }}">{{ __('site.more') }} →</a>
            @endif
        </div>
        <div class="about-media" style="background-image:url('{{ asset($config['page_banner'] ?? '/static/campus/campus_08.jpg') }}')"></div>
    </div>
</section>
@endif

{{-- 焦点 + 新闻公告 --}}
@if(!empty($modules['focus_news']))
<section class="block wrap">
    <div class="mag-layout">
        <div class="mag-feature card-surface">
            <div class="block-head">
                <h2>{{ __('site.focus') }}</h2>
            </div>
            @if($lead)
                @php
                    $leadImg = $lead instanceof \App\Models\Banner ? $lead->imageUrl() : $lead->coverUrl();
                    $leadTitle = method_exists($lead, 'displayTitle') ? $lead->displayTitle() : $lead->title;
                    $leadLink = $lead instanceof \App\Models\Banner ? $lead->linkUrl() : $lead->url();
                @endphp
                <a class="feature-card" href="{{ $leadLink }}">
                    <div class="feature-media" @if($leadImg) style="background-image:url('{{ $leadImg }}')" @endif></div>
                    <div class="feature-body">
                        <span class="tag">{{ __('site.focus') }}</span>
                        <h3>{{ $leadTitle }}</h3>
                    </div>
                </a>
                @if($restFocus->isNotEmpty())
                    <ul class="feature-rail">
                        @foreach($restFocus as $item)
                            @php
                                $img = $item instanceof \App\Models\Banner ? $item->imageUrl() : $item->coverUrl();
                                $title = method_exists($item, 'displayTitle') ? $item->displayTitle() : $item->title;
                                $link = $item instanceof \App\Models\Banner ? $item->linkUrl() : $item->url();
                            @endphp
                            <li>
                                <a href="{{ $link }}">
                                    @if($img)<img src="{{ $img }}" alt="">@endif
                                    <span>{{ $title }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            @else
                <p class="empty-tip">{{ __('site.no_focus') }}</p>
            @endif
        </div>

        <div class="mag-feed">
            <div class="card-surface feed-panel">
                <div class="block-head">
                    <h2>{{ $newsChannel ? (method_exists($newsChannel,'displayName') ? $newsChannel->displayName() : $newsChannel->name) : __('site.school_news') }}</h2>
                    @if($newsChannel)
                        <a class="text-more" href="{{ $newsChannel->url() }}">{{ __('site.more') }} →</a>
                    @endif
                </div>
                @if($news->isNotEmpty())
                    <ul class="story-list">
                        @foreach($news->take(7) as $i => $a)
                            <li class="{{ $i === 0 ? 'lead' : '' }}">
                                <a href="{{ $a->url() }}" @if($a->isExternal()) target="_blank" @endif>
                                    <span class="story-title">{{ method_exists($a,'displayTitle') ? $a->displayTitle() : $a->title }}</span>
                                    <time>{{ optional($a->published_at)->format('Y-m-d') }}</time>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="empty-tip">{{ __('site.no_news') }}</p>
                @endif
            </div>

            <div class="card-surface feed-panel">
                <div class="block-head">
                    <h2>{{ $noticeChannel ? (method_exists($noticeChannel,'displayName') ? $noticeChannel->displayName() : $noticeChannel->name) : __('site.notices') }}</h2>
                    @if($noticeChannel)
                        <a class="text-more" href="{{ $noticeChannel->url() }}">{{ __('site.more') }} →</a>
                    @endif
                </div>
                @if($notices->isNotEmpty())
                    <ul class="notice-board">
                        @foreach($notices->take(5) as $a)
                            <li>
                                <a href="{{ $a->url() }}" @if($a->isExternal()) target="_blank" @endif>
                                    <time>{{ optional($a->published_at)->format('m/d') }}</time>
                                    <span>{{ method_exists($a,'displayTitle') ? $a->displayTitle() : $a->title }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="empty-tip">{{ __('site.no_notices') }}</p>
                @endif
            </div>
        </div>
    </div>
</section>
@endif

{{-- 学校优势 --}}
@if(!empty($modules['advantages']) && $advantages->isNotEmpty())
<section class="block wrap">
    <div class="block-head">
        <h2>{{ $advTitle }}</h2>
        <a class="text-more" href="{{ route('channel.show', 'youshi') }}">{{ __('site.more') }} →</a>
    </div>
    <div class="advantage-grid">
        @foreach($advantages as $i => $a)
            <a class="advantage-card card-surface" href="{{ $a->url() }}">
                <span class="adv-no">{{ str_pad((string)($i+1), 2, '0', STR_PAD_LEFT) }}</span>
                <h3>{{ method_exists($a,'displayTitle') ? $a->displayTitle() : $a->title }}</h3>
                <p>{{ \Illuminate\Support\Str::limit(strip_tags($a->summary ?: $a->content), 72) }}</p>
            </a>
        @endforeach
    </div>
</section>
@endif

{{-- 课程设置 --}}
@if(!empty($modules['courses']) && $courseCards->isNotEmpty())
<section class="block wrap">
    <div class="block-head">
        <h2>{{ $courseTitle }}</h2>
        <a class="text-more" href="{{ route('channel.show', 'kecheng') }}">{{ __('site.more') }} →</a>
    </div>
    <div class="course-grid">
        @foreach($courseCards as $c)
            <a class="course-card card-surface" href="{{ $c->url() }}">
                <h3>{{ method_exists($c,'displayName') ? $c->displayName() : $c->name }}</h3>
                <span class="course-go">{{ __('site.more') }} →</span>
            </a>
        @endforeach
    </div>
</section>
@endif

@if(!empty($modules['shortcuts']) && $shortcuts->isNotEmpty())
<section class="block wrap">
    <div class="block-head">
        <h2>{{ $isEn ? 'Quick Links' : '服务入口' }}</h2>
    </div>
    <div class="service-grid">
        @foreach($shortcuts as $s)
            @php
                $raw = method_exists($s,'displayTitle') ? $s->displayTitle() : $s->title;
                $parts = explode('|', (string) $raw);
                $label = $parts[0] ?? $raw;
            @endphp
            <a class="service-tile" href="{{ $s->linkUrl() }}">
                <span class="service-ico" aria-hidden="true">{{ mb_substr($label, 0, 1) }}</span>
                <span class="service-label">{{ $label }}</span>
            </a>
        @endforeach
    </div>
</section>
@endif

@if(!empty($modules['campus']) && $campusPhotos->isNotEmpty())
<section class="block wrap">
    <div class="block-head">
        <h2>{{ __('site.campus_scenery') }}</h2>
        <a class="text-more" href="{{ route('channel.show', 'xiaoyuan-huanjing') }}">{{ __('site.more') }} →</a>
    </div>
    <div class="photo-mosaic">
        @foreach($campusPhotos->take(8) as $i => $p)
            <figure class="photo-cell cell-{{ $i % 5 }}">
                <img src="{{ $p->imageUrl() }}" alt="{{ method_exists($p,'displayTitle') ? $p->displayTitle() : $p->title }}" loading="lazy">
                @if(method_exists($p,'displayTitle') ? $p->displayTitle() : $p->title)
                    <figcaption>{{ method_exists($p,'displayTitle') ? $p->displayTitle() : $p->title }}</figcaption>
                @endif
            </figure>
        @endforeach
    </div>
</section>
@endif

@if(!empty($modules['links']) && ($imageLinks->isNotEmpty() || collect($linkGroups)->flatten()->isNotEmpty()))
<section class="block wrap partners">
    <div class="block-head">
        <h2>{{ $isEn ? 'Partners & Links' : '合作与链接' }}</h2>
    </div>
    @if($imageLinks->isNotEmpty())
        <div class="partner-logos">
            @foreach($imageLinks as $l)
                <a href="{{ $l->url }}" target="_blank" rel="noopener">
                    <img src="{{ $l->logo }}" alt="{{ method_exists($l,'displayTitle') ? $l->displayTitle() : $l->title }}">
                </a>
            @endforeach
        </div>
    @endif
    <div class="partner-chips">
        @foreach(['central','city','resource','school','other'] as $g)
            @foreach($linkGroups[$g] ?? [] as $l)
                <a class="chip" href="{{ $l->url }}" target="_blank" rel="noopener">{{ method_exists($l,'displayTitle') ? $l->displayTitle() : $l->title }}</a>
            @endforeach
        @endforeach
    </div>
</section>
@endif
@endsection
