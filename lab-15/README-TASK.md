# Лабораторная №15 — Backend REST API

## Цель
Перенести операции аутентификации и статей на HTTP JSON-интерфейс. Предыдущий веб-сайт оставляем работоспособным для защиты (API — отдельные маршруты /api и namespace). Также добавлены API для комментариев, модерации и уведомлений, чтобы ранее реализованная функциональность не ограничивалась HTML.

## Подготовка
Собери lab-15 из lab-14 через setup.py. В контейнере cd /workspace/lab-15 и php artisan migrate (если не использовался --migrate). Sanctum уже установлен в лабе 6; не ставь его повторно. .env хранит отдельный путь SQLite. Запуск:
```bash
php artisan serve --host=0.0.0.0 --port=8000
```
Во втором терминале php artisan queue:work для старых Pusher/email задач; при необходимости php artisan schedule:run однократно для показа статистики.

## Код
- app/Http/Controllers/Api/AuthController.php — регистрация читателя, вход с Hash::check, выдача Bearer-токена через Sanctum, профиль, отзыв только текущего API-токена.
- app/Http/Controllers/Api/ArticleController.php — CRUD и пагинация, JSON вместо view/redirect, политики из lab-07, валидация, поддержка кеша lab-13, уведомлений lab-12, событий lab-11 и очереди lab-10. GET отдельной статьи использует middleware lab-14, считающий просмотр.
- app/Http/Controllers/Api/CommentController.php — создание комментария, изменение/удаление, модерация и сброс кеша.
- app/Http/Controllers/Api/NotificationController.php — список непрочитанных и отметка прочтения только принадлежащего пользователю уведомления.
- routes/api.php — публичные GET, регистрация, вход, защищённые маршруты auth:sanctum. В Laravel 10 RouteServiceProvider автоматически добавляет /api; второй префикс вручную не нужен.
- Newswire.postman_collection.json — коллекция с последовательными запросами и проверками HTTP-кодов.

## Эндпоинты (относительно /api)

| Метод | Путь | Доступ |
|---|---|---|
| POST | /register (также /signin) | гость |
| POST | /login | гость |
| GET | /me | токен |
| POST | /logout | токен |
| GET | /articles?page=1 | публичный |
| GET | /articles/{article} | публичный |
| POST | /articles | модератор |
| PUT | /articles/{article} | модератор |
| DELETE | /articles/{article} | модератор |
| POST | /articles/{article}/comments | читатель/модератор согласно старым шлюзам |
| PUT | /comments/{comment} | согласно старым шлюзам |
| DELETE | /comments/{comment} | согласно старым шлюзам |
| GET | /comments/moderation | модератор |
| PATCH | /comments/{comment}/approve | модератор |
| DELETE | /comments/{comment}/reject | модератор |
| GET | /notifications | владелец, токен |
| POST | /notifications/{notification}/read | владелец, токен |

## Postman
1. php artisan route:list --path=api
2. Импортируй Newswire.postman_collection.json из корня lab-15 (Import -> File).
3. В переменных коллекции укажи moderator_email и moderator_password существующего аккаунта модератора. Не сохраняй реальные данные или токены в Git. base_url = http://localhost:8000/api. Если reader_email уже зарегистрирован, пропусти регистрацию или измени email.
4. Запускай запросы 01–19 по порядку. После входа токены сохраняются в переменных коллекции, после создания статьи её ID сохраняется для следующих запросов.
5. Все запросы включают Accept: application/json. Запросы с JSON включают Content-Type: application/json. Для защищённых запросов: Authorization: Bearer <token>.
6. Результаты: 201 создание; 200 чтение/изменение; 204 удаление (пустой ответ); 401 неизвестный пароль/нет токена/отозван токен; 403 недостаточно прав; 404 ресурс не найден; 422 неверные входные данные. 429 — превышение лимита запросов. Протести 403 от имени читателя и 422 с пустым заголовком.

## Быстрая проверка без Postman
```bash
curl -i -H 'Accept: application/json' http://localhost:8000/api/articles
curl -i -X POST -H 'Accept: application/json' -H 'Content-Type: application/json' \
  -d '{"name":"API Reader","email":"new-api@example.test","password":"ReaderDemo123"}' \
  http://localhost:8000/api/register
```
Используй Postman, чтобы не выводить токен в публичный терминал на защите. Пример тестового пароля в коллекции относится только к создаваемому тестовому читателю, не к реальному модератору.

## Краткая защита
- REST: архитектурный подход, где ресурсы имеют URI, а действия определяются методами HTTP. API возвращает данные, а не HTML.
- API stateless: каждый API-запрос несёт необходимую аутентификацию (токен), нет зависимости от веб-сессии.
- JSON — текстовый формат обмена структурированными данными.
- GET чтение, POST создание, PUT полное изменение, PATCH частичное изменение, DELETE удаление.
- Sanctum выдаёт токен, сохраняет его хеш в БД. Клиент отправляет исходный токен в Bearer, middleware проверяет его.
- Почему login не Auth::attempt? В API не нужна сессия; проверяем Hash::check и выдаём токен.
- Logout удаляет текущий PersonalAccessToken, другие токены не затрагиваются.
- Аутентификация — кто пользователь, авторизация — какие действия ему доступны.
- validate возвращает 422 с errors при Accept application/json. Policy возвращает 403 для запрещённой операции.
- Route model binding находит статью по ID и выдаёт 404 при отсутствии.
- API не возвращает хеш пароля, секреты и лишние поля пользователя.
- В отличие от веб-форм Blade, Bearer-запросы к API не требуют @csrf: они не основаны на автоматически отправляемой сессионной cookie. При cookie-auth SPA правила CSRF другие.
- Веб-маршруты сохранили параллельно, чтобы показать сайт и API, не ломая задания 1–14. Ссылки на статические HTML-страницы и формы не нужно переносить: их назначение заменено JSON-операциями.
