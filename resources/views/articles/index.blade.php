@extends('layouts.app')

@section('title', 'Новости')

@section('content')
    <h1>Новости</h1>

    @foreach ($articles as $article)
        <div style="margin-bottom: 30px;">
            <img src="{{ asset($article->preview_image) }}" alt="{{ $article->name }}">
            <h3>{{ $article->name }}</h3>
            <small>{{ $article->date }}</small>
            <p>{{ $article->shortDesc }}</p>
        </div>
    @endforeach
@endsection