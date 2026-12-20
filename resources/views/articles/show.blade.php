@extends('layouts.app')

@section('content')
<div class="container py-4">
    <a href="{{ route('articles.index') }}" class="btn btn-link px-0 mb-3">&larr; Назад к статьям</a>

    <article class="card mb-4">
        <div class="card-body">
            <h1 class="card-title mb-2">{{ $article->name }}</h1>

            <div class="text-muted small mb-3">
                Дата: {{ $article->date }}
            </div>

            @if($article->shortDesc)
                <p class="lead">{{ $article->shortDesc }}</p>
            @endif

            <div class="mb-3">
                {!! nl2br(e($article->desc)) !!}
            </div>

            @if (auth()->user()?->can('update', $article) || auth()->user()?->can('delete', $article))
                <div class="d-flex gap-2">
                    @can('update', $article)
                        <a href="{{ route('articles.edit', $article) }}" class="btn btn-outline-primary btn-sm">
                            Редактировать
                        </a>
                    @endcan

                    @can('delete', $article)
                        <form method="POST" action="{{ route('articles.destroy', $article) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Удалить</button>
                        </form>
                    @endcan
                </div>
            @endif
        </div>
    </article>

    @if(session('status'))
        <div class="alert alert-info">{{ session('status') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="mb-4">
        <h2 class="h4 mb-3">Комментарии</h2>

        @forelse($article->comments as $comment)
            <div class="card mb-2">
                <div class="card-body py-2">
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <strong>{{ $comment->user?->name ?? $comment->author_name ?? 'Пользователь' }}</strong>
                        <span>{{ $comment->created_at?->format('d.m.Y H:i') }}</span>
                    </div>
                    <p class="mb-0">{{ $comment->body }}</p>
                </div>
            </div>
        @empty
            <p class="text-muted">Пока нет одобренных комментариев.</p>
        @endforelse
    </section>

    <section>
        <h3 class="h5 mb-3">Добавить комментарий</h3>

        @auth
            <form method="POST" action="{{ route('comments.store', $article) }}">
                @csrf

                <div class="mb-3">
                    <textarea
                        name="body"
                        rows="4"
                        class="form-control @error('body') is-invalid @enderror"
                        placeholder="Напишите комментарий..."
                        required
                    >{{ old('body') }}</textarea>
                    @error('body')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Отправить на модерацию</button>
            </form>
        @else
            <div class="alert alert-secondary">
                Чтобы оставить комментарий, <a href="{{ route('login') }}">войдите в аккаунт</a>.
            </div>
        @endauth
    </section>
</div>
@endsection