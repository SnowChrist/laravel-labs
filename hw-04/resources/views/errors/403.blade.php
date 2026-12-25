
@extends('layouts.app')

@section('title', 'Доступ запрещён')

@section('content')

    <div class="error-page">

        <div class="error-code">403</div>

        <h1>Доступ запрещён</h1>

        <p class="error-description">
            {{ $exception->getMessage() ?: 'У вас недостаточно прав для выполнения этого действия.' }}
        </p>

        <a href="{{ route('articles') }}"
           class="btn btn-primary">
            Вернуться к новостям
        </a>

    </div>

@endsection
