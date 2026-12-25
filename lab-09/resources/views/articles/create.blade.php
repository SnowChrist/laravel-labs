@extends('layouts.app')

@section('content')
    <h1>Добавить новость</h1>

    <form  class="article-form" action="{{ route('articles.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="title">Заголовок</label>
            <input
                class="form-control"
                type="text"
                name="title"
                id="title"
                value="{{ old('title') }}"
                required
            >
            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="content">Текст новости</label>
            <textarea
                class="form-control"
                id="content"
                name="content"
                rows="6"
                required
            >{{ old('content') }}</textarea>
            @error('content')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Сохранить новость
            </button>

             <a href="{{ route('articles') }}" class="btn btn-secondary">
                 Отмена
            </a>
        </div>
    </form>

    <a href="{{ route('articles') }}">Назад к списку новостей</a>
@endsection