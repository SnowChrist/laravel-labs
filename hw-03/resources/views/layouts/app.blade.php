<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Newswire')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">Выйти</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Войти</a>
                    <a href="{{ route('signin') }}">Регистрация</a>
                @endauth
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

</body>
</html>