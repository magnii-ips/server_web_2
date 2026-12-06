@extends('layouts.app')

@section('title', $article['name'])

@section('content')
    <h1>{{ $article['name'] }}</h1>
    <img src="{{ asset($article['full_image']) }}" alt="{{ $article['name'] }}" style="max-width: 100%;">
    <p>{{ $article['desc'] }}</p>
    <a href="{{ url('/') }}">← Назад</a>
@endsection