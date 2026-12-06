@php
    $routeExists = fn ($uri) => collect(\Illuminate\Support\Facades\Route::getRoutes()->getRoutes())
        ->contains(fn ($r) => $r->uri() === $uri && in_array('GET', $r->methods()));

    $menu = [
        ['uri' => '/',        'title' => 'Главная',     'active' => request()->is('/')],
        ['uri' => 'articles', 'title' => 'Новости',     'active' => request()->is('articles*')],
        ['uri' => 'about',    'title' => 'О нас',       'active' => request()->is('about')],
        ['uri' => 'contacts', 'title' => 'Контакты',    'active' => request()->is('contacts')],
        ['uri' => 'signin',   'title' => 'Регистрация', 'active' => request()->is('signin')],
    ];
@endphp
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
            @foreach ($menu as $item)
                @if ($routeExists($item['uri']))
                    <a href="{{ url($item['uri']) }}" class="{{ $item['active'] ? 'active' : '' }}">{{ $item['title'] }}</a>
                @endif
            @endforeach
        </nav>
    </header>

    <main class="main">
        @yield('content')
    </main>

    <footer class="footer">
        {{ config('app.name') }}
    </footer>
</body>
</html>