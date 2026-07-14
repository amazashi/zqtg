<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Banner;
use App\Models\Channel;
use App\Models\FriendLink;
use App\Models\SiteConfig;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $config = SiteConfig::allCached();
        $on = fn (string $key, bool $default = true) => ($config[$key] ?? ($default ? '1' : '0')) === '1';

        $banners = $on('mod_hero')
            ? Banner::active()->ofPosition('home_banner')->get()
            : collect();
        $focus = $on('mod_focus_news')
            ? Banner::active()->ofPosition('home_focus')->limit(4)->get()
            : collect();
        $campusPhotos = $on('mod_campus')
            ? Banner::active()->ofPosition('campus_photo')->get()
            : collect();
        $shortcuts = $on('mod_shortcuts')
            ? Banner::active()->ofPosition('shortcut')->get()
            : collect();

        $newsChannel = Channel::where('slug', 'xinwen')
            ->orWhere('slug', 'xuexiao-xinwen')
            ->orWhere('name', '新闻动态')
            ->orWhere('name', '学校新闻')
            ->first();
        $noticeChannel = Channel::where('slug', 'tongzhi')
            ->orWhere('slug', 'tongzhi-gonggao')
            ->orWhere('name', '通知公告')
            ->first();

        $news = ($on('mod_focus_news') && $newsChannel)
            ? $newsChannel->publishedArticles()->limit(9)->get()
            : collect();
        $notices = ($on('mod_focus_news') && $noticeChannel)
            ? $noticeChannel->publishedArticles()->limit(9)->get()
            : collect();

        $focusArticles = collect();
        if ($on('mod_focus_news') && $focus->isEmpty()) {
            $focusArticles = Article::published()->where('is_slide', true)
                ->orderByDesc('published_at')->limit(4)->get();
        }

        $imageLinks = collect();
        $linkGroups = [];
        if ($on('mod_links')) {
            $imageLinks = FriendLink::active()->ofGroup('image')->get();
            foreach (['central', 'city', 'resource', 'school', 'other'] as $g) {
                $linkGroups[$g] = FriendLink::active()->ofGroup($g)->get();
            }
        }

        // 优势 / 课程：首页卡片数据
        $advantageChannel = Channel::where('slug', 'youshi')->orWhere('name', '学校优势')->first();
        $advantages = ($on('mod_advantages') && $advantageChannel)
            ? $advantageChannel->publishedArticles()->limit(5)->get()
            : collect();

        $courseCards = collect();
        if ($on('mod_courses')) {
            // 首页课程三大板块：国内 / 国际 / 素质教育
            $courseCards = Channel::visible()
                ->whereIn('slug', ['guonei-kecheng', 'guoji-kecheng', 'suzhi-jiaoyu'])
                ->orderBy('sort')
                ->get();
        }

        $modules = [
            'hero' => $on('mod_hero'),
            'focus_news' => $on('mod_focus_news'),
            'about' => $on('mod_about'),
            'advantages' => $on('mod_advantages'),
            'courses' => $on('mod_courses'),
            'shortcuts' => $on('mod_shortcuts'),
            'campus' => $on('mod_campus'),
            'links' => $on('mod_links'),
        ];

        return view('home.index', compact(
            'banners', 'focus', 'focusArticles', 'campusPhotos', 'shortcuts',
            'news', 'notices', 'newsChannel', 'noticeChannel',
            'imageLinks', 'linkGroups', 'advantages', 'courseCards',
            'modules', 'config'
        ));
    }

    public function search(Request $request): View
    {
        $keyword = trim((string) $request->get('keyword', $request->get('q', '')));
        $articles = collect();
        if ($keyword !== '') {
            $articles = Article::published()
                ->where(function ($q) use ($keyword) {
                    $q->where('title', 'like', "%{$keyword}%")
                        ->orWhere('summary', 'like', "%{$keyword}%")
                        ->orWhere('content', 'like', "%{$keyword}%");
                })
                ->orderByDesc('published_at')
                ->paginate(15)
                ->withQueryString();
        }

        return view('home.search', compact('keyword', 'articles'));
    }
}
