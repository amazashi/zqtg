<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', '管理后台') - {{ $siteConfig['site_name'] ?? '省常中' }}</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('head')
</head>
<body class="admin-body">
<div class="admin-layout">
    <aside class="admin-side">
        <div class="brand">{{ $siteConfig['site_name'] ?? '省常中' }}<br><small style="font-weight:normal;opacity:.8">内容管理后台</small></div>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">工作台</a>
            <a href="{{ route('admin.channels.index') }}" class="{{ request()->routeIs('admin.channels.*') ? 'active' : '' }}">栏目管理</a>
            <a href="{{ route('admin.articles.index') }}" class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">文章管理</a>
            <a href="{{ route('admin.banners.index') }}" class="{{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">首页运营</a>
            <a href="{{ route('admin.links.index') }}" class="{{ request()->routeIs('admin.links.*') ? 'active' : '' }}">友情链接</a>
            <a href="{{ route('admin.config.edit') }}" class="{{ request()->routeIs('admin.config.*') ? 'active' : '' }}">站点配置</a>
            <a href="{{ route('home') }}" target="_blank">打开前台</a>
        </nav>
    </aside>
    <div class="admin-main">
        <div class="admin-top">
            <div>@yield('title', '工作台')</div>
            <div>
                {{ auth()->user()->name ?? '' }}
                <form action="{{ route('admin.logout') }}" method="post" style="display:inline">
                    @csrf
                    <button class="btn btn-sm btn-gray" type="submit">退出</button>
                </form>
            </div>
        </div>
        <div class="admin-content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-error">
                    <ul style="margin:0;padding-left:18px">
                        @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
@stack('scripts')
</body>
</html>
