@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <h1>Регистрация</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 10px;">
            <label for="name">Имя</label><br>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
        </div>

        <div style="margin-bottom: 10px;">
            <label for="email">Email</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
        </div>

        <div style="margin-bottom: 10px;">
            <label for="password">Пароль</label><br>
            <input type="password" id="password" name="password">
        </div>

        <div style="margin-bottom: 10px;">
            <label for="password_confirmation">Подтверждение пароля</label><br>
            <input type="password" id="password_confirmation" name="password_confirmation">
        </div>

        <button type="submit">Зарегистрироваться</button>
    </form>
@endsection