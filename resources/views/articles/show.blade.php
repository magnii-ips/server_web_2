@extends('layouts.app')

@section('title', $article->name)

@section('content')
    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <h1>{{ $article->name }}</h1>
    <small>{{ $article->date }}</small>

    @if ($article->full_image)
        <p><img src="{{ asset($article->full_image) }}" alt="{{ $article->name }}" style="max-width: 100%;"></p>
    @endif

    <p>{{ $article->desc }}</p>

    <a href="/articles/{{ $article->id }}/edit">Редактировать</a>
    <p><a href="/articles">← К списку</a></p>
@endsection