# Study Portal — учебный проект Laravel

Проект содержит учебные примеры работы с Laravel: маршруты, контроллеры, модели,
миграции и базовую настройку приложения.

## Требования

- PHP 8.3 или новее
- Composer
- Node.js и npm
- Поддерживаемая Laravel база данных (по умолчанию SQLite)

## Установка

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Создайте файл базы данных SQLite, если он ещё не существует:

```bash
touch database/database.sqlite
```

Затем выполните миграции:

```bash
php artisan migrate
```

Установите frontend-зависимости и запустите сборку:

```bash
npm install
npm run build
```

Для локального запуска:

```bash
php artisan serve
```

## Основные маршруты

- `/` — главная страница
- `/about` — информация о проекте
- `/contacts` — контакты
- `/posts` — список публикаций
- `/post/{id}` — публикация по идентификатору
- `/article` — пример страницы статьи
- `/user` и `/user/all` — примеры маршрутов пользователей
- `/city/{name}` — пример маршрута с названием города
- `/blog/...`, `/admin/...`, `/shop/...` — примеры группировки маршрутов

## Структура

- `app/Http/Controllers` — контроллеры приложения
- `app/Models` — Eloquent-модели
- `database/migrations` — миграции базы данных
- `database/seeders` — демонстрационные данные
- `resources/views` — Blade-шаблоны
- `routes/web.php` — web-маршруты

Проект предназначен для обучения и демонстрации базовых возможностей Laravel.
