@extends('layouts.app')

@section('content')
    <h1>Редактирование новости</h1>

    <form class="article-form" action="{{ route('articles.update', $article->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for='title'>Заголовок</label>
            <input
                class="form-control"
                type="text"
                name="title"
                id="title"
                value="{{ old('title', $article->title) }}"
                required
            >

            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label for="content">Текст новости</label>
            <textarea
                class="form-control"
                id="content"
                name="content"
                rows="6"
                required
            >{{ old('content', $article->content) }}</textarea>

            @error('content')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Сохранить изменения</button>
    </form>
@endsection