<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="header">
        <nav class="nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Главная</a>
            <a href="{{ route('articles.index') }}" class="{{ request()->is('articles*') ? 'active' : '' }}">Новости</a>

            @can('create', \App\Models\Article::class)
                <a href="{{ route('articles.create') }}" class="{{ request()->routeIs('articles.create') ? 'active' : '' }}">Создать новость</a>
            @endcan

            <a href="{{ url('/about') }}" class="{{ request()->is('about') ? 'active' : '' }}">О нас</a>
            <a href="{{ url('/contacts') }}" class="{{ request()->is('contacts') ? 'active' : '' }}">Контакты</a>

            @auth
                <span>{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Вход</a>
                <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}">Регистрация</a>
            @endauth
        </nav>
    </header>

    <main class="main">
        @if (session('status'))
            <p style="color: green;">{{ session('status') }}</p>
        @endif

        @if (session('error'))
            <p style="color: red;">{{ session('error') }}</p>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        {{ config('app.name') }}
    </footer>
</body>
</html>