@extends('layouts.app')

@section('content')
    <h1>{{ $article->title }}</h1>
    <p>{{ $article->content }}</p>
    
    <div class="article-actions">
        @can('update', $article)
            <a href="{{ route('articles.edit', $article) }}"
            class="btn btn-secondary">
                Редактировать
            </a>
        @endcan

        @can('delete', $article)
            <form action="{{ route('articles.destroy', $article) }}"
                method="POST">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger">
                    Удалить
                </button>
            </form>
        @endcan
    </div>

    <section class="comments-section">

        <h2>Комментарии ({{ $article->comments->count() }})</h2>

        @if (session('success'))
            <div class="alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @can('create-comment')
            <form action="{{ route('comments.store', $article) }}"
                method="POST"
                class="comment-form">

                @csrf

                <div class="form-group">
                    <label for="comment-content">Ваш комментарий</label>

                    <textarea
                        id="comment-content"
                        name="content"
                        class="form-control"
                        rows="4"
                        maxlength="1000"
                        placeholder="Напишите комментарий..."
                        required
                    >{{ old('content') }}</textarea>

                    @error('content')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Отправить
                </button>
            </form>
        @endcan

        @guest
            <p class="comment-notice">
                <a href="{{ route('login') }}">Войдите</a>,
                чтобы оставить комментарий.
            </p>
        @endguest

        <div class="comments-list">
            @forelse($article->comments as $comment)

                <div class="comment-card">

                    <div class="comment-header">
                        <span class="comment-author">
                            {{ $comment->user->name }}
                        </span>

                        <span class="comment-date">
                            {{ $comment->created_at->format('d.m.Y H:i') }}
                        </span>
                    </div>

                    <p class="comment-content">
                        {{ $comment->content }}
                    </p>

                    <div class="comment-actions">

                        @can('update-comment')
                            <a href="{{ route('comments.edit', $comment) }}"
                            class="btn btn-secondary">
                                Редактировать
                            </a>
                        @endcan

                        @can('delete-comment')
                            <form action="{{ route('comments.destroy', $comment) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger">
                                    Удалить
                                </button>
                            </form>
                        @endcan

                    </div>
                </div>

            @empty
                <p class="comment-notice">
                    Пока нет комментариев.
                </p>
            @endforelse
        </div>

    </section>

    
    <a href="{{ route('articles') }}">Назад к списку новостей</a>
@endsection