<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Channel;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ChannelController extends Controller
{
    public function show(string $slug): View|RedirectResponse
    {
        $channel = Channel::visible()
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug);
                if (ctype_digit($slug)) {
                    $q->orWhere('id', (int) $slug);
                }
            })
            ->firstOrFail();

        if ($channel->type === Channel::TYPE_LINK && $channel->external_url) {
            return redirect()->away($channel->external_url);
        }

        $sidebar = $channel->sidebarChannels();
        $breadcrumbs = $channel->breadcrumbs();

        if ($channel->type === Channel::TYPE_OVERVIEW) {
            $children = Channel::visible()->where('parent_id', $channel->id)->orderBy('sort')->get();
            $blocks = $children->map(function (Channel $child) {
                return [
                    'channel' => $child,
                    'articles' => $child->publishedArticles()->limit(6)->get(),
                ];
            });
            return view('channel.overview', compact('channel', 'sidebar', 'breadcrumbs', 'blocks'));
        }

        if ($channel->type === Channel::TYPE_SINGLE) {
            $article = $channel->publishedArticles()->first();
            return view('channel.single', compact('channel', 'sidebar', 'breadcrumbs', 'article'));
        }

        // 默认列表
        $articles = $channel->publishedArticles()->paginate(15);
        return view('channel.list', compact('channel', 'sidebar', 'breadcrumbs', 'articles'));
    }
}
