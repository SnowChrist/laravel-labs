@extends('layouts.app')

@section('title', 'Модерация комментариев')

@section('content')

    <h1>Модерация комментариев</h1>

    @if (session('success'))
        <div class="alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    <p class="moderation-count">
        Ожидают модерации: {{ $comments->count() }}
    </p>

    <div class="comments-list">
        @forelse ($comments as $comment)
            <div class="comment-card">

                <div class="comment-header">
                    <span class="comment-author">
                        {{ $comment->user->name }}
                    </span>

                    <span class="comment-date">
                        {{ $comment->created_at->format('d.m.Y H:i') }}
                    </span>
                </div>

                <div class="moderation-article">
                    Статья:
                    <a href="{{ route('articles.show', $comment->article) }}">
                        {{ $comment->article->title }}
                    </a>
                </div>

                <p class="comment-content">
                    {{ $comment->content }}
                </p>

                <div class="comment-actions">

                    <form action="{{ route('comments.approve', $comment) }}"
                          method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn btn-success">
                            Принять
                        </button>
                    </form>

                    <form action="{{ route('comments.reject', $comment) }}"
                          method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger">
                            Отклонить
                        </button>
                    </form>

                </div>
            </div>
        @empty
            <p>Нет комментариев, ожидающих модерации.</p>
        @endforelse
    </div>

@endsection