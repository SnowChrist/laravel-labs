@extends('layouts.app')

@section('content')
    <h1>{{ $article->title }}</h1>
    <p>{{ $article->content }}</p>
    
    <div class="article-actions">
        <a href="{{ route('articles.edit', $article->id) }}"
        class="btn btn-primary">
            Редактировать
        </a>

        <form action="{{ route('articles.destroy', $article->id) }}"
            method="POST"
            onsubmit="return confirm('Удалить эту новость?')">
            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-danger">
                Удалить
            </button>
        </form>

        <a href="{{ route('articles') }}"
        class="btn btn-secondary">
            К списку новостей
        </a>
    </div>
    
    <a href="{{ route('articles') }}">Назад к списку новостей</a>
@endsection