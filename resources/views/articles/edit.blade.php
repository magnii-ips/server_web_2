@extends('layouts.app')

@section('title', 'Редактирование')

@section('content')
    <h1>Редактирование статьи</h1>

    <form action="/articles/{{ $article->id }}" method="POST">
        @csrf
        @method('PUT')
        @include('articles._form')
        <button type="submit">Сохранить</button>
    </form>

    <p><a href="/articles">← К списку</a></p>
@endsection