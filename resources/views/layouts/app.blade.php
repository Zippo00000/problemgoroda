<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Проблемы города')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/portal.css') }}" rel="stylesheet">
</head>
<body>
    <div class="site-shell">
        <header class="site-header">
            <div class="wrap site-header__inner">
                <a class="brand" href="{{ route('home') }}">
                    <span class="brand__badge">PG</span>
                    <span>
                        <strong>Проблемы города</strong>
                        <small>Портал заявок на благоустройство</small>
                    </span>
                </a>

                <button class="nav-toggle" type="button" data-nav-toggle aria-label="Открыть меню">Меню</button>

                <nav class="site-nav" data-nav-panel>
                    <a href="{{ route('home') }}">Главная</a>

                    @auth
                        <a href="{{ route('applications.index') }}">Мои заявки</a>
                        <a href="{{ route('applications.create') }}">Создать заявку</a>

                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.index') }}">Админ-панель</a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="button button--ghost" type="submit">Выход</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}">Вход</a>
                        <a class="button button--primary" href="{{ route('register') }}">Регистрация</a>
                    @endauth
                </nav>
            </div>
        </header>

        <main>
            @if(session('status'))
                <div class="wrap flash flash--success">{{ session('status') }}</div>
            @endif

            @if($errors->any())
                <div class="wrap flash flash--error">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="{{ asset('js/portal.js') }}" defer></script>
</body>
</html>
