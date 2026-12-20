@extends('layouts.app')

@section('title', 'Новости')

@section('content')
    <h1>Новости</h1>

    @if (session('success'))
        <p class="alert-success">{{ session('success') }}</p>
    @endif

    @can('create', \App\Models\Article::class)
        <p><a href="{{ route('articles.create') }}" class="btn">+ Добавить статью</a></p>
    @endcan

    @foreach ($articles as $article)
        <article class="news-item">
            @if ($article->preview_image)
                <a href="{{ route('articles.show', $article) }}">
                    <img class="news-img" src="{{ asset($article->preview_image) }}" alt="{{ $article->name }}">
                </a>
            @endif

            <div class="news-body">
                <h3><a href="{{ route('articles.show', $article) }}">{{ $article->name }}</a></h3>
                <small>{{ $article->date }}</small>
                <p>{{ $article->shortDesc }}</p>

                @if (auth()->user()?->can('update', $article) || auth()->user()?->can('delete', $article))
                    <div class="news-actions">
                        @can('update', $article)
                            <a href="{{ route('articles.edit', $article) }}" class="btn btn-light">Редактировать</a>
                        @endcan

                        @can('delete', $article)
                            <form action="{{ route('articles.destroy', $article) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Удалить</button>
                            </form>
                        @endcan
                    </div>
                @endif
            </div>
        </article>
    @endforeach

    {{ $articles->links() }}
@endsection