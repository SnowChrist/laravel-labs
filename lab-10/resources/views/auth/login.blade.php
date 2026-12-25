
@extends('layouts.app')

@section('title', 'Вход в аккаунт')

@section('content')
    <h1>Вход в аккаунт</h1>

    @if ($errors->any())
        <div class="auth-errors">
            <strong>Ошибка авторизации:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST" class="auth-form">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                value="{{ old('email') }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">Пароль</label>
            <input
                type="password"
                id="password"
                name="password"
                class="form-control"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary">
            Войти
        </button>
    </form>

    <p class="auth-link">
        Нет аккаунта?
        <a href="{{ route('signin') }}">Зарегистрироваться</a>
    </p>
@endsection
