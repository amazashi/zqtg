<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\ChannelController as AdminChannelController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FriendLinkController;
use App\Http\Controllers\Admin\SiteConfigController;
use App\Http\Controllers\Admin\UploadController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ChannelController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// 语言切换（session）
Route::get('/lang/{locale}', function (string $locale) {
    $locale = $locale === 'en' ? \App\Support\Locale::EN : \App\Support\Locale::ZH;
    session(['locale' => $locale]);
    return redirect()->back(fallback: route('home'));
})->whereIn('locale', ['zh', 'zh_CN', 'en'])->name('lang.switch');

// 前台
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [HomeController::class, 'search'])->name('search');
Route::get('/channel/{slug}', [ChannelController::class, 'show'])->name('channel.show');
Route::get('/article/{id}', [ArticleController::class, 'show'])->whereNumber('id')->name('article.show');

// 后台登录
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('channels', AdminChannelController::class)->except(['show']);
        Route::resource('articles', AdminArticleController::class)->except(['show']);

        Route::get('banners', [BannerController::class, 'index'])->name('banners.index');
        Route::post('banners', [BannerController::class, 'store'])->name('banners.store');
        Route::put('banners/{banner}', [BannerController::class, 'update'])->name('banners.update');
        Route::delete('banners/{banner}', [BannerController::class, 'destroy'])->name('banners.destroy');

        Route::get('links', [FriendLinkController::class, 'index'])->name('links.index');
        Route::post('links', [FriendLinkController::class, 'store'])->name('links.store');
        Route::delete('links/{link}', [FriendLinkController::class, 'destroy'])->name('links.destroy');

        Route::get('config', [SiteConfigController::class, 'edit'])->name('config.edit');
        Route::post('config', [SiteConfigController::class, 'update'])->name('config.update');

        Route::post('upload/image', [UploadController::class, 'image'])->name('upload.image');
    });
});
