@extends('layouts.app')

@section('title', $channel->displayName().' - '.\App\Support\Locale::config($siteConfig, 'site_name', __('site.school_portal')))

@section('banner')
<div class="page-hero">
    <div class="wrap page-hero-inner">
        <p class="crumb">
            <a href="{{ route('home') }}">{{ __('site.home') }}</a>
            @foreach($breadcrumbs as $b)
                <span>/</span>
                <a href="{{ $b->url() }}">{{ $b->displayName() }}</a>
            @endforeach
        </p>
        <h1>{{ $channel->displayName() }}</h1>
    </div>
</div>
@endsection

@section('content')
<div class="wrap content-split">
    <aside class="side-rail">
        <h3>{{ __('site.channel_nav') }}</h3>
        <ul>
            @forelse($sidebar as $item)
                <li class="{{ $item->id === $channel->id ? 'on' : '' }}">
                    <a href="{{ $item->url() }}">{{ $item->displayName() }}</a>
                </li>
            @empty
                <li class="on"><a href="{{ $channel->url() }}">{{ $channel->displayName() }}</a></li>
            @endforelse
        </ul>
    </aside>
    <section class="overview-grid">
        @forelse($blocks as $block)
            <article class="card-surface overview-card">
                <div class="block-head">
                    <h2>{{ $block['channel']->displayName() }}</h2>
                    <a class="text-more" href="{{ $block['channel']->url() }}">{{ __('site.more') }} →</a>
                </div>
                <ul class="story-list compact">
                    @forelse($block['articles'] as $a)
                        <li>
                            <a href="{{ $a->url() }}" @if($a->isExternal()) target="_blank" @endif>
                                <span class="story-title">{{ $a->displayTitle() }}</span>
                                <time>{{ optional($a->published_at)->format('m-d') }}</time>
                            </a>
                        </li>
                    @empty
                        <li class="muted">{{ __('site.no_content') }}</li>
                    @endforelse
                </ul>
            </article>
        @empty
            <p class="empty-tip">{{ __('site.no_subchannels') }}</p>
        @endforelse
    </section>
</div>
@endsection
