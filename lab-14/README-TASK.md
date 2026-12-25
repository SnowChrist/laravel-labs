# Лабораторная №14 — планировщик задач

## Цель
Собирать количество успешных запросов на просмотр статей и количество новых комментариев за текущие сутки, автоматически рассылать отчёт на почту всех модераторов.

## Подготовка
Через общий setup.py создай lab-14 поверх lab-13. В Dev Containers открой /workspace/lab-14 и проверь .env: DB_DATABASE=/workspace/lab-14/database/database.sqlite (кавычки допустимы); настройки Mail.ru прошлой лабораторной сохраняются. Установщик добавит миграцию, если указан --migrate. Вручную: php artisan migrate.

## Код и изменения (уже внесёт setup.py)
1. app/Models/ArticleView.php — модель одного просмотра.
2. database/migrations/2026_12_24_140000_create_article_views_table.php — URL, article_id, дата. При удалении статьи сохраняется исторический просмотр (nullOnDelete).
3. app/Http/Middleware/RecordArticleView.php — после выполнения успешного GET show() записывает URL. Не считает 404, форму редактирования, список новостей и запросы на добавление комментариев.
4. app/Http/Kernel.php — зарегистрирован псевдоним 'article.view' => \App\Http\Middleware\RecordArticleView::class в $middlewareAliases (либо $routeMiddleware).
5. routes/web.php — к существующему маршруту ArticleController::show добавлен ->middleware('article.view'). Для resource-маршрута посредник проверяет имя метода show().
6. app/Mail/DailyStatisticsMail.php и resources/views/emails/daily-statistics.blade.php — письмо в стиле Newswire.
7. app/Console/Commands/SendDailyStatistics.php — команда newswire:daily-statistics, подсчёт записей по created_at с начала текущих суток до now(), получение всех модераторов по роли.
8. app/Console/Kernel.php, внутри schedule():

    ```php
    $schedule->command('newswire:daily-statistics')
        ->everyMinute()
        ->withoutOverlapping();
    ```

Ручное создание классов эквивалентно php artisan make:model ArticleView -m, make:middleware RecordArticleView, make:command SendDailyStatistics, make:mail DailyStatisticsMail. Полный код уже лежит в files/; повторно команды make не нужны.

## Проверка
Терминал 1: php artisan serve --host=0.0.0.0 --port=8000.
Терминал 2 (если нужны старые задания): php artisan queue:work.
В браузере несколько раз открой существующие статьи и создай комментарий от читателя. Проверяй:
```bash
php artisan schedule:list
php artisan tinker
```
```php
App\Models\ArticleView::latest()->limit(5)->get();
App\Models\ArticleView::whereDate('created_at', today())->count();
App\Models\Comment::whereDate('created_at', today())->count();
exit
```
Затем:
```bash
php artisan schedule:run
```
Открой почту модератора: письмо должно содержать дату, просмотры и число новых комментариев. Если нужно отладить только команду: php artisan newswire:daily-statistics. Если SMTP недоступен, временно установи MAIL_MAILER=log, выполни php artisan config:clear, запусти команду и посмотри storage/logs/laravel.log. Для реальной демонстрации верни SMTP.

schedule:run проверяет задания один раз. schedule:work вызывает планировщик каждую минуту в foreground. В Linux production обычно ставят cron: * * * * * cd /path/to/project && php artisan schedule:run. По методичке everyMinute нужен для защиты, но не держи его постоянно — письмо будет приходить каждую минуту! В промышленном приложении нужен dailyAt и контроль дублирования ежедневного отчёта.

## Краткая защита
- Планировщик: запускает зарегистрированные задачи по времени. Очередь: выполняет задания, уже поставленные на выполнение.
- Artisan: интерфейс командной строки Laravel. Signature определяет имя команды, handle — её логику.
- Middleware: обрабатывает запрос до/после контроллера. $next($request) передаёт управление дальше.
- Почему после $next? Чтобы считать только успешные просмотры (2xx), включая cache hit.
- Почему сохраняем URL в таблицу? Данные можно агрегировать за период, анализировать популярность статей. Не записываем query string с возможными чувствительными значениями.
- whereBetween + count: SQL-подсчёт записей в интервале времени.
- why everyMinute? Преподаватель может сразу увидеть работу планировщика. dailyAt — для настоящей ежедневной отправки.
- withoutOverlapping: не запускает вторую копию команды, пока выполняется предыдущая.
- Время суток зависит от config('app.timezone'), одинакового для Eloquent и подсчётов.
- При удалении новости история просмотров сохраняется благодаря nullable foreign key + nullOnDelete.
