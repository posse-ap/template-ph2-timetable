<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'POSSE大学 時間割アプリ')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="site-header__inner">
            <a href="{{ route('entries.index') }}" class="site-brand">POSSE大学 時間割</a>
            <nav class="site-nav" aria-label="メインナビゲーション">
                <a href="{{ route('entries.index') }}" class="site-nav__link {{ request()->routeIs('entries.index') ? 'site-nav__link--active' : '' }}">
                    マイ時間割
                </a>
                <a href="{{ route('entries.create') }}" class="site-nav__link {{ request()->routeIs('entries.create') ? 'site-nav__link--active' : '' }}">
                    授業を登録
                </a>
                <a href="{{ route('timetable.index') }}" class="site-nav__link {{ request()->routeIs('timetable.index') ? 'site-nav__link--active' : '' }}">
                    大学開講一覧
                </a>
            </nav>
        </div>
    </header>

    <main class="container">
        @if (session('status'))
            <div class="alert alert-success" role="status">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
