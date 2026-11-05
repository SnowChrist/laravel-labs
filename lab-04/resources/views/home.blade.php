@extends('layouts.app')

@section('title', 'Главная')

@section('content')
    <h1>Последние новости</h1>

    <p>Всего новостей : {{ count($articles) }}</p>

    @foreach ($articles as $index => $article)
        <article class = "news-card">
            <a href="{{ url('/galery/' . $index) }}">
                <img
                    src="{{ asset($article['preview_image']) }}"
                    alt="{{ $article['name'] }}"
                    class="news-image"
                >
            </a>
            <h2>{{ $article['name'] }}</h2>

            <p>Дата пбуликации: {{ $article['date'] }}</p>

            <p>{{ $article['desc'] }}</p>
        </article>
    @endforeach
@endsection