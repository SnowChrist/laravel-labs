@extends('layouts.app')

@section('content')
    <h1>Редактирование комментария</h1>
    <form action="{{ route('comments.update', ['comment' => $comment->id]) }}"
        method="POST" class="article-form">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="content">Комментарий</label>
            <textarea name="content" id="content" class="form-control"
                maxlength="2000" required>{{ old('content', $comment->content) }}</textarea>
            @error('content')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Сохранить</button>
            <a class="btn btn-secondary" href="{{ route('articles.show', ['article' => $comment->article_id]) }}">Отмена</a>
        </div>
    </form>
@endsection
