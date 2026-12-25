# Домашнее задание №2 — структура и конфигурация Laravel

## Требование
Изучить все каталоги Laravel, объяснить настройки config/app.php и настроить проект. Отдельная копия lab-01, созданная в hw-02. Изменены .env и config/app.php.

```env
APP_NAME="Newswire"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_TIMEZONE=Europe/Moscow
APP_LOCALE=ru
APP_FAKER_LOCALE=ru_RU
```
В config/app.php timezone, locale, faker_locale читаются из env, fallback_locale=en. APP_DEBUG=true только для локальной разработки. Дата/часовой пояс — Москва для учебного проекта. Наличие русской локали не переводит ошибки автоматически, если для них нет русских языковых файлов.

## Директории
| Каталог | Назначение |
|---|---|
| app | Прикладной PHP-код |
| app/Http/Controllers | Обработка запросов |
| app/Http/Middleware | Промежуточная обработка HTTP |
| app/Models | Eloquent-модели |
| app/Providers | Регистрация и запуск сервисов |
| app/Console | Artisan-команды, планировщик |
| bootstrap | Запуск фреймворка и кеш загрузки |
| config | Конфигурационные файлы |
| database/migrations | Изменение схемы БД |
| database/factories | Генерация тестовых сущностей |
| database/seeders | Наполнение БД данными |
| public | Публичная точка входа, CSS, JS, изображения |
| resources/views | Blade-шаблоны |
| resources/css, resources/js | Исходники фронтенда для сборки |
| routes | Маршруты web, api, console, channels |
| storage | Логи, сессии, кеш, приватные/загружаемые файлы |
| tests | Автоматические тесты |
| vendor | PHP-зависимости Composer |
| node_modules (если установлен) | JS-зависимости npm |
| lang (если создан) | Переводы |
| .env | Настройки конкретного окружения |
| artisan | Запуск команд Laravel |
| composer.json / composer.lock | Зависимости PHP и зафиксированные версии |
| package.json / package-lock.json | Зависимости JS и зафиксированные версии |
| vite.config.js | Настройки Vite |

## config/app.php
| Настройка | Что означает |
|---|---|
| name | Название приложения |
| env | Окружение: local, production, testing |
| debug | Показывать расширенную диагностику; отключать в production |
| url | Базовый URL приложения, в т.ч. для генерации ссылок из CLI |
| asset_url | Необязательный базовый URL ресурсов, например CDN |
| timezone | Часовой пояс приложения |
| locale | Основная локаль |
| fallback_locale | Резервная локаль |
| faker_locale | Локаль генератора тестовых данных Faker |
| key | Секретный ключ шифрования, не публиковать |
| cipher | Алгоритм шифрования (обычно AES-256-CBC) |
| maintenance | Настройки режима обслуживания: driver и при наличии store |
| providers | Зарегистрированные сервис-провайдеры |
| aliases | Псевдонимы классов/фасадов |

Конкретный набор зависит от версии шаблона Laravel 10.

## Проверка
```bash
cd /workspace/hw-02
php artisan config:clear
php artisan tinker
```
```php
config('app.name');
config('app.locale');
config('app.timezone');
now();
exit
```
Ожидается Newswire, ru, Europe/Moscow. Затем php artisan serve --host=0.0.0.0 --port=8000.

## Краткая защита
.env — параметры окружения, config — централизованная конфигурация. env() читается в конфигурационных файлах, config() используется в коде. config:clear сбрасывает кеш конфигурации. App key нельзя публиковать; timezone задаёт часовой пояс дат приложения. Благодаря отдельной папке и .env настройки не затрагивают другие работы.
