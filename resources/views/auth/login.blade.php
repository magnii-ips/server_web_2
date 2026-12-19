@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    <h1>Вход</h1>

    @if (session('status'))
        <p style="color: green;">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 10px;">
            <label for="email">Email</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
        </div>

        <div style="margin-bottom: 10px;">
            <label for="password">Пароль</label><br>
            <input type="password" id="password" name="password">
        </div>

        <label style="display: block; margin-bottom: 10px;">
            <input type="checkbox" name="remember" value="1"> Запомнить меня
        </label>

        <button type="submit">Войти</button>
    </form>
@endsection