<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function show(int $id): View|RedirectResponse
    {
        $article = Article::with(['channel', 'attaches'])->published()->findOrFail($id);

        if ($article->isExternal()) {
            return redirect()->away($article->external_url);
        }

        $article->increment('hits');

        $channel = $article->channel;
        $sidebar = $channel ? $channel->sidebarChannels() : collect();
        $breadcrumbs = $channel ? $channel->breadcrumbs() : collect();

        $prev = Article::published()
            ->where('channel_id', $article->channel_id)
            ->where('published_at', '<', $article->published_at)
            ->orderByDesc('published_at')
            ->first();

        $next = Article::published()
            ->where('channel_id', $article->channel_id)
            ->where('published_at', '>', $article->published_at)
            ->orderBy('published_at')
            ->first();

        return view('article.show', compact('article', 'channel', 'sidebar', 'breadcrumbs', 'prev', 'next'));
    }
}
