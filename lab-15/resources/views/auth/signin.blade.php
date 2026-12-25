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

        <form action = "{{ url('/signin') }}" method="POST" class="auth-form">
            @csrf

            <div class="form-group">
                <label for="name">Имя</label>
                <input
                    class="form-control"
                    type = "text"
                    id = "name"
                    name = "name"
                    value = "{{ old('name') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    class="form-control"
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Пароль</label>
                <input
                    class="form-control"
                    type="password"
                    id="password"
                    name="password"
                    required
                    minlength="8"
                >
            </div>

            <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
        </form>
    </div>
@endsection
