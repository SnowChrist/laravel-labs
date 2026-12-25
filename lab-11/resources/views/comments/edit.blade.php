
@extends('layouts.app')

@section('title', 'Редактирование комментария')

@section('content')

    <h1>Редактирование комментария</h1>

    <p class="comment-edit-author">
        Автор: {{ $comment->user->name }}
    </p>

    <form action="{{ route('comments.update', $comment) }}"
          method="POST"
          class="article-form">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="content">Текст комментария</label>

            <textarea
                id="content"
                name="content"
                class="form-control"
                rows="5"
                maxlength="1000"
                required
            >{{ old('content', $comment->content) }}</textarea>

            @error('content')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Сохранить
            </button>

            <a href="{{ route('articles.show', $comment->article_id) }}"
               class="btn btn-secondary">
                Отмена
            </a>
        </div>

    </form>

@endsection
