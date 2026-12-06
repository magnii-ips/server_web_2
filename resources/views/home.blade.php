@extends('layouts.app')

@section('title', 'Главная')

@section('content')
    <h1>Статьи</h1>

    @foreach ($articles as $id => $article)
        <div style="margin-bottom: 30px;">
            <a href="{{ url('/galery/' . $id) }}">
                <img src="{{ asset($article['preview_image']) }}" alt="{{ $article['name'] }}">
            </a>
            <h3>{{ $article['name'] }}</h3>
            <small>{{ $article['date'] }}</small>
            <p>{{ $article['shortDesc'] ?? \Illuminate\Support\Str::limit($article['desc'], 100) }}</p>
        </div>
    @endforeach
@endsection