# Домашнее задание №3 — CRUD комментариев

## Цель
Создать модель, миграцию, контроллер и фабрику комментариев, настроить связи и полный CRUD, удалять связанные комментарии при удалении новости.

Основа lab-06 — готовые статьи и вход/регистрация. Личные права авторов входят в ДЗ4, поэтому здесь авторство не хранится. Запись комментариев доступна только вошедшим пользователям; это учебный этап, не production.

## Файлы
- app/Models/Comment.php — HasFactory, fillable, belongsTo Article.
- app/Models/Article.php — добавлен comments(): HasMany.
- database/migrations/...create_comments_table.php — article_id (foreignId, cascadeOnDelete), content, timestamps.
- database/factories/CommentFactory.php — тестовый текст и Article::factory().
- app/Http/Controllers/CommentController.php — store, edit, update, destroy; чтение (Read) выполняется в ArticleController::show, загружает comments.
- routes/web.php — POST /articles/{article}/comments, GET /comments/{comment}/edit, PUT /comments/{comment}, DELETE /comments/{comment}. Middleware auth:sanctum.
- resources/views/articles/show.blade.php — список, форма, кнопки.
- resources/views/comments/homework-edit.blade.php — форма редактирования.
- public/css/style.css — добавлены стили на основе :root.

## Проверка
```bash
cd /workspace/hw-03
php artisan migrate
php artisan route:list --path=comments
php artisan serve --host=0.0.0.0 --port=8000
```
Войди через сайт, открой любую статью, добавь комментарий, измени его, удали. Пустая строка и текст длиннее 2000 символов не должны сохраняться. Для проверки каскада создай тестовую статью, добавь комментарий, удали именно эту статью (не чужие учебные данные).
Фабрика проверяется в Tinker:
```php
$article = App\Models\Article::firstOrFail();
App\Models\Comment::factory()->for($article)->count(2)->create();
$article->comments()->count();
exit
```

## Защита
CRUD — Create, Read, Update, Delete. HasMany: статья содержит много комментариев, BelongsTo: комментарий принадлежит статье. Foreign key article_id связывает таблицы. cascadeOnDelete удаляет дочерние записи при удалении статьи на уровне БД, предотвращая «сиротские» записи. Factory создаёт тестовые данные. В HTML форма POST, @method('PUT'/'DELETE') сообщает Laravel настоящий метод, @csrf защищает запрос. validate проверяет входные данные на сервере. 
