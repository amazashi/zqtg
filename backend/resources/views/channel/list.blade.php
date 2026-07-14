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
    <section class="content-panel card-surface">
        <ul class="article-feed">
            @forelse($articles as $a)
                <li>
                    <a href="{{ $a->url() }}" @if($a->isExternal()) target="_blank" @endif>
                        <div>
                            <h3>{{ $a->displayTitle() }}</h3>
                            @if($a->displaySummary())
                                <p>{{ \Illuminate\Support\Str::limit(strip_tags($a->displaySummary()), 90) }}</p>
                            @endif
                        </div>
                        <time>{{ optional($a->published_at)->format('Y-m-d') }}</time>
                    </a>
                </li>
            @empty
                <p class="empty-tip">{{ __('site.no_articles') }}</p>
            @endforelse
        </ul>
        <div class="pagination-wrap">{{ $articles->links() }}</div>
    </section>
</div>
@endsection
