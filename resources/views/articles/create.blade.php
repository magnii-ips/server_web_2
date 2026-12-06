@extends('layouts.app')

@section('title', 'Новая статья')

@section('content')
    <h1>Новая статья</h1>

    <form action="/articles" method="POST">
        @csrf
        @include('articles._form')
        <button type="submit">Создать</button>
    </form>

    <p><a href="/articles">← К списку</a></p>
@endsection