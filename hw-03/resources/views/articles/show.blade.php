@extends('layouts.app')

@section('title', $article->title . ' — Newswire')

@section('content')
    <a class="gallery-back" href="{{ route('articles') }}">← К списку новостей</a>

    <h1 class="hw-article-title">{{ $article->title }}</h1>
    <p class="hw-comment-meta">{{ $article->created_at->format('d.m.Y H:i') }}</p>
    <div class="hw-article-body">{{ $article->content }}</div>

    @auth
        <div class="article-actions">
            <a class="btn btn-secondary" href="{{ route('articles.edit', $article) }}">Редактировать статью</a>
            <form action="{{ route('articles.destroy', $article) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit">Удалить статью</button>
            </form>
        </div>
    @endauth
    <section class="hw-comments">
        <h2>Комментарии ({{ $article->comments->count() }})</h2>

        @forelse ($article->comments as $comment)
            <article class="hw-comment">
                <div class="hw-comment-meta">
                    {{ $comment->created_at->format('d.m.Y H:i') }}
                </div>

                <p class="hw-comment-content">{{ $comment->content }}</p>

                <div class="article-actions">
                    @auth
                        <a
                            href="{{ route('comments.edit', ['comment' => $comment->id]) }}"
                            class="btn btn-secondary"
                        >Редактировать</a>

                        <form
                            action="{{ route('comments.destroy', ['comment' => $comment->id]) }}"
                            method="POST"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Удалить</button>
                        </form>
                    @endauth
                </div>
            </article>
        @empty
            <p>Пока нет комментариев.</p>
        @endforelse

        @auth
            <form
                action="{{ route('comments.store', ['article' => $article->id]) }}"
                method="POST"
                class="article-form"
            >
                @csrf
                <div class="form-group">
                    <label for="comment-content">Новый комментарий</label>
                    <textarea id="comment-content" name="content" class="form-control"
                        maxlength="2000" required>{{ old('content') }}</textarea>
                    @error('content')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form-actions">
                    <button class="btn btn-primary" type="submit">Отправить</button>
                </div>
            </form>
        @else
            <p><a href="{{ route('login') }}">Войдите</a>, чтобы оставить комментарий.</p>
        @endauth
    </section>
@endsection
