@extends('layouts.app')

@section('title', 'Новый комментарий')

@section('content')
    <h1>Новый комментарий</h1>
    <p>К статье: {{ $article->name }}</p>

    <form action="/articles/{{ $article->id }}/comments" method="POST">
        @csrf
        @include('comments._form')
        <button type="submit">Добавить</button>
    </form>

    <p><a href="/articles/{{ $article->id }}">← К статье</a></p>
@endsection