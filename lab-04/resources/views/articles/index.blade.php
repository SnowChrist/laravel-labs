@extends('layouts.app')

@section('content')
    <h1>Список новостей</h1>

    @forelse ($articles as $article)
        <article>
            <h2>{{ $article->title }}</h2>
            <p>{{ $article->content }}</p>
        </article>
    @empty
        <p>Новостей пока нет.</p>
    @endforelse
@endsection