@extends('layouts.app')

@section('content')
    <div class = "page-card">
        <h1>Регистрация</h1>
        @if ($errors->any())
            <div style="color: red; margin-bottom: 15px;">
                <strong>Ошибка регистрации:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action = "{{ url('/signin') }}" method="POST">
            @csrf

            <div>
                <label for="name">Имя</label>
                <input
                    type = "text"
                    id = "name"
                    name = "name"
                    required
                >
            </div>

            <div>
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                >
            </div>

            <div>
                <label for="password">Пароль</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    minlength="8"
                >
            </div>

            <button type="submit">Зарегистрироваться</button>
        </form>
    </div>
@endsection
