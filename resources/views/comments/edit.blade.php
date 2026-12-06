@extends('layouts.app')

@section('title', 'Редактирование комментария')

@section('content')
    <h1>Редактирование комментария</h1>

    <form action="/comments/{{ $comment->id }}" method="POST">
        @csrf
        @method('PUT')
        @include('comments._form')
        <button type="submit">Сохранить</button>
    </form>

    <p><a href="/articles/{{ $comment->article_id }}">← К статье</a></p>
@endsection