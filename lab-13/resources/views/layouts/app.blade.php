<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Newswire')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <header class="site-header">
        <div class="container header-inner">
            <a href="/" class="logo">Newswire.</a>

            
            <nav class="nav">
                <a href="{{ route('home') }}">Главная</a>
                <a href="{{ route('about') }}">О нас</a>
                <a href="{{ route('contacts') }}">Контакты</a>
                <a href="{{ route('articles') }}">Новости</a>
                

                @auth
                    <span class="nav-user">
                        {{ Auth::user()->name }}

                        <span class="nav-role">
                            {{ Auth::user()->isModerator() ? 'Модератор' : 'Читатель' }}
                        </span>
                    </span>

                    @include('components.notifications')

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-secondary">
                            Выйти
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Войти</a>
                    <a href="{{ route('signin') }}">Регистрация</a>
                @endauth
                @can('create', \App\Models\Article::class)
                    <a href="{{ route('articles.create') }}">
                        Создать новость
                    </a>
                @endcan
                @can('moderate-comments')
                    <a href="{{ route('comments.moderation') }}">
                        Модерация
                    </a>
                @endcan
            </nav>

        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <div class="page-card">
                @yield('content')
            </div>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>Нашатырёв Альберт Андреевич, группа 251-321</p>
        </div>
    </footer>
    
    <div id="app"></div>

</body>
</html>