@extends('layouts.app')

@section('title', $article->displayTitle().' - '.\App\Support\Locale::config($siteConfig, 'site_name', __('site.school_portal')))

@section('banner')
<div class="page-hero">
    <div class="wrap page-hero-inner">
        <p class="crumb">
            <a href="{{ route('home') }}">{{ __('site.home') }}</a>
            @foreach($breadcrumbs as $b)
                <span>/</span>
                <a href="{{ $b->url() }}">{{ $b->displayName() }}</a>
            @endforeach
            <span>/</span>
            <span>{{ __('site.body') }}</span>
        </p>
        <h1>{{ $channel ? $channel->displayName() : __('site.body') }}</h1>
    </div>
</div>
@endsection

@section('content')
<div class="wrap content-split">
    <aside class="side-rail">
        <h3>{{ __('site.channel_nav') }}</h3>
        <ul>
            @forelse($sidebar as $item)
                <li class="{{ $channel && $item->id === $channel->id ? 'on' : '' }}">
                    <a href="{{ $item->url() }}">{{ $item->displayName() }}</a>
                </li>
            @empty
                @if($channel)
                    <li class="on"><a href="{{ $channel->url() }}">{{ $channel->displayName() }}</a></li>
                @endif
            @endforelse
        </ul>
    </aside>
    <article class="content-panel card-surface article-sheet">
        <h1 class="sheet-title">{{ $article->displayTitle() }}</h1>
        @if($article->displaySubtitle())
            <p class="sheet-sub">{{ $article->displaySubtitle() }}</p>
        @endif
        <div class="sheet-meta">
            <span>{{ __('site.published_at') }} {{ optional($article->published_at)->format('Y-m-d') }}</span>
            <span>{{ __('site.views') }} {{ $article->hits }}</span>
            @if($article->source)<span>{{ __('site.source') }} {{ $article->source }}</span>@endif
            @if($article->editor)<span>{{ __('site.editor') }} {{ $article->editor }}</span>@endif
        </div>
        <div class="rich-body">{!! $article->displayContent() !!}</div>

        @if($article->attaches->isNotEmpty())
            <div class="attach-box">
                <strong>{{ __('site.attachments') }}</strong>
                <ul>
                    @foreach($article->attaches as $f)
                        <li><a href="{{ $f->url }}" target="_blank" rel="noopener">{{ $f->name }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endif

        <nav class="pager-nav">
            <div>
                <span>{{ __('site.prev_article') }}</span>
                @if($prev)
                    <a href="{{ $prev->url() }}">{{ $prev->displayTitle() }}</a>
                @else
                    <em>{{ __('site.none') }}</em>
                @endif
            </div>
            <div>
                <span>{{ __('site.next_article') }}</span>
                @if($next)
                    <a href="{{ $next->url() }}">{{ $next->displayTitle() }}</a>
                @else
                    <em>{{ __('site.none') }}</em>
                @endif
            </div>
        </nav>
    </article>
</div>
@endsection
