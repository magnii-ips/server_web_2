<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Блог') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @media (min-width: 992px) {
            .navbar-expand-lg .navbar-collapse {
                display: flex !important;
                visibility: visible !important;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/articles') }}">Блог</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/articles') }}">Статьи</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/about') }}">О нас</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/contacts') }}">Контакты</a>
                    </li>

                    @auth
                        @if(auth()->user()->isModerator())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('articles.create') }}">Создать статью</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('moderation.comments.index') }}">
                                    Модерация комментариев
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <ul class="navbar-nav align-items-lg-center">
                    @auth
                        @php
                            $unreadNotifications = auth()->user()->unreadNotifications;
                        @endphp
                        <li class="nav-item dropdown me-2">
                            <a
                                class="nav-link dropdown-toggle position-relative"
                                href="#"
                                role="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                            >
                                Уведомления
                                @if($unreadNotifications->count() > 0)
                                    <span class="badge bg-danger ms-1">{{ $unreadNotifications->count() }}</span>
                                @endif
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" style="min-width: 300px;">
                                @forelse($unreadNotifications as $notification)
                                    <li>
                                        <a
                                            class="dropdown-item text-wrap"
                                            href="{{ route('notifications.read', $notification->id) }}"
                                        >
                                            <div class="fw-semibold">
                                                {{ $notification->data['name'] ?? $notification->data['title'] ?? 'Новая статья' }}
                                            </div>
                                            <small class="text-muted">
                                                {{ $notification->created_at->diffForHumans() }}
                                            </small>
                                        </a>
                                    </li>
                                @empty
                                    <li>
                                        <span class="dropdown-item-text text-muted">
                                            Нет непрочитанных уведомлений
                                        </span>
                                    </li>
                                @endforelse
                            </ul>
                        </li>
                        <li class="nav-item">
                            <span class="navbar-text me-3">{{ auth()->user()->name }}</span>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ url('/logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary btn-sm">Выйти</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Войти</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Регистрация</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <div
        id="realtime-notifications"
        class="toast-container position-fixed bottom-0 end-0 p-3"
        style="z-index: 1080;"
        aria-live="polite"
        aria-atomic="true"
    ></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>