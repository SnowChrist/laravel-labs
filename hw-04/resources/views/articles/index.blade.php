@extends('layouts.app')

@section('content')
    <h1>Список новостей</h1>
    @can('create', \App\Models\Article::class)
        <a href="{{ route('articles.create') }}"
        class="btn btn-primary">
            Создать новость
        </a>
    @endcan

    @forelse ($articles as $article)
        <article>
            <h2>
                <a href="{{ route('articles.show', ['article' => $article->id]) }}">
                    {{ $article->title }}
                </a>
            </h2>
            <p>{{ $article->content }}</p>
        </article>
    @empty
        <p>Новостей пока нет.</p>
    @endforelse

    @if ($articles->hasPages())
        <nav class="pagination" aria-label="Страницы новостей">
            @for ($page = 1; $page <= $articles->lastPage(); $page++)
                <a
                    href="{{ $articles->url($page) }}"
                    class="pagination-link {{ $page == $articles->currentPage() ? 'active' : '' }}"
                    @if ($page == $articles->currentPage()) aria-current="page" @endif
                >
                    {{ $page }}
                </a>
            @endfor
        </nav>
    @endif
@endsection
<!-- sync-test -->
<!-- blade-sync-test -->
