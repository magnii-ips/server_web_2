@extends('layouts.app')

@section('title', 'Новости')

@section('content')
    <style>
    .pagination {
        display: flex;
        gap: 6px;
        list-style: none;
        padding: 0;
        margin: 30px 0;
    }
    .pagination li a,
    .pagination li span {
        display: block;
        padding: 6px 12px;
        border: 1px solid #ccc;
        border-radius: 4px;
        background: #fff;
        color: #2d3748;
        text-decoration: none;
    }
    .pagination li a:hover {
        background: #e2e8f0;
    }
    .pagination li.active span {
        background: #2d3748;
        border-color: #2d3748;
        color: #fff;
    }
    .pagination li.disabled span {
        color: #aaa;
        background: #f0f0f0;
    }
</style>

    <h1>Новости</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <p><a href="/articles/create">+ Добавить статью</a></p>

    @foreach ($articles as $article)
        <div style="margin-bottom: 30px;">
            @if ($article->preview_image)
                <a href="/articles/{{ $article->id }}">
                    <img src="{{ asset($article->preview_image) }}" alt="{{ $article->name }}" style="max-width: 300px;">
                </a>
            @endif
            <h3><a href="/articles/{{ $article->id }}">{{ $article->name }}</a></h3>
            <small>{{ $article->date }}</small>
            <p>{{ $article->shortDesc }}</p>

            <a href="/articles/{{ $article->id }}/edit">Редактировать</a>

            <form action="/articles/{{ $article->id }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Удалить</button>
            </form>
        </div>
    @endforeach

    {{ $articles->links() }}
@endsection