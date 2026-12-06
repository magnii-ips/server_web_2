@extends('layouts.app')

@section('title', 'Новости')

@section('content')
    <h1>Новости</h1>

    @if (session('success'))
        <p class="alert-success">{{ session('success') }}</p>
    @endif

    <p><a href="/articles/create" class="btn">+ Добавить статью</a></p>

    @foreach ($articles as $article)
        <article class="news-item">
            @if ($article->preview_image)
                <a href="/articles/{{ $article->id }}">
                    <img class="news-img" src="{{ asset($article->preview_image) }}" alt="{{ $article->name }}">
                </a>
            @endif

            <div class="news-body">
                <h3><a href="/articles/{{ $article->id }}">{{ $article->name }}</a></h3>
                <small>{{ $article->date }}</small>
                <p>{{ $article->shortDesc }}</p>

                <div class="news-actions">
                    <a href="/articles/{{ $article->id }}/edit" class="btn btn-light">Редактировать</a>

                    <form action="/articles/{{ $article->id }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Удалить</button>
                    </form>
                </div>
            </div>
        </article>
    @endforeach

    {{ $articles->links() }}
@endsection