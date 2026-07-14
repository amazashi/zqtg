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
    <article class="content-panel card-surface article-sheet">
        @if($article)
            <h2 class="sheet-title">{{ $article->displayTitle() }}</h2>
            <div class="rich-body">{!! $article->displayContent() !!}</div>
        @else
            <p class="empty-tip">{{ __('site.no_content') }}</p>
        @endif
    </article>
</div>
@endsection
