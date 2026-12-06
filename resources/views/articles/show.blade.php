@extends('layouts.app')

@section('title', $article->name)

@section('content')
    @if (session('success'))
        <p class="alert-success">{{ session('success') }}</p>
    @endif

    <h1>{{ $article->name }}</h1>
    <small>{{ $article->date }}</small>

    @if ($article->full_image)
        <p><img src="{{ asset($article->full_image) }}" alt="{{ $article->name }}" style="max-width: 100%;"></p>
    @endif

    <p>{{ $article->desc }}</p>

    <a href="/articles/{{ $article->id }}/edit" class="btn btn-light">Редактировать</a>

    <h2>Комментарии ({{ $article->comments->count() }})</h2>

    <p><a href="/articles/{{ $article->id }}/comments/create" class="btn">+ Добавить комментарий</a></p>

    @foreach ($article->comments as $comment)
        <div class="news-item" style="display: block;">
            <strong>{{ $comment->author }}</strong>
            <small>{{ $comment->created_at->format('d.m.Y H:i') }}</small>
            <p>{{ $comment->text }}</p>

            <div class="news-actions">
                <a href="/comments/{{ $comment->id }}/edit" class="btn btn-light">Редактировать</a>

                <form action="/comments/{{ $comment->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger">Удалить</button>
                </form>
            </div>
        </div>
    @endforeach

    <p><a href="/articles">← К списку</a></p>
@endsection