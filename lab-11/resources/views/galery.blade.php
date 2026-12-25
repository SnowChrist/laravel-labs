@extends('layouts.app')

@section('content')
    <div class="gallery-page">
        <a href="{{ url('/') }}" class="gallery-back">
            ← Вернуться к новостям
        </a>

        <h1>{{ $article['name'] }}</h1>

        <img
            src="{{ asset($article['full_image']) }}"
            alt="{{ $article['name'] }}"
            class="gallery-image"
        >
    </div>
@endsection