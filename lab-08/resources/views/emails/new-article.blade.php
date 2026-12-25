<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новая статья на сайте</title>
</head>
<body style="font-family: Arial, sans-serif; color: #172033;">
    <h1 style="color: #2563eb;">
        Добавлена новая статья
    </h1>

    <p>Здравтсвуйте!</p>
    <p>На сайте была добавлена новая статья.</p>

    <h2>{{ $article->title }}</h2>
    <p>{{ $article->content }}</p>

    <p>
        Дата публикации: {{ $article->created_at->format('d.m.Y H:i') }}
    </p>

    <hr style="border: 1px solid #e2e8f0;">

    <p style="color: #64748b; font-size: 12px;">
        Это автоматическое уведомление сайта.
    </p>
</body>
</html>