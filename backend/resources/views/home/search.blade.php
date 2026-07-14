@extends('layouts.app')

@section('title', __('site.search').' - '.\App\Support\Locale::config($siteConfig, 'site_name', __('site.school_portal')))

@section('banner')
<div class="page-hero compact">
    <div class="wrap page-hero-inner">
        <h1>{{ __('site.search_results') }}</h1>
        @if($keyword)<p class="crumb">{{ $keyword }}</p>@endif
    </div>
</div>
@endsection

@section('content')
<div class="wrap">
    <div class="card-surface search-panel">
        <form action="{{ route('search') }}" method="get" class="search-bar">
            <input type="search" name="keyword" value="{{ $keyword }}" placeholder="{{ __('site.search_keyword_placeholder') }}">
            <button class="btn-solid" type="submit">{{ __('site.search') }}</button>
        </form>

        @if($keyword === '')
            <p class="empty-tip">{{ __('site.search_empty_keyword') }}</p>
        @elseif($articles->isEmpty())
            <p class="empty-tip">{{ __('site.search_no_result') }}</p>
        @else
            <ul class="article-feed">
                @foreach($articles as $a)
                    <li>
                        <a href="{{ $a->url() }}" @if($a->isExternal()) target="_blank" @endif>
                            <div>
                                <h3>{{ $a->displayTitle() }}</h3>
                            </div>
                            <time>{{ optional($a->published_at)->format('Y-m-d') }}</time>
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="pagination-wrap">{{ $articles->links() }}</div>
        @endif
    </div>
</div>
@endsection
