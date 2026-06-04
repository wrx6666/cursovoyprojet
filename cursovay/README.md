# RustTweaker — курсовой проект (учебный MVC на PHP)

## Что нужно (без XAMPP)

1. **PHP 8+** с расширениями `pdo_mysql` (и желательно `mbstring`)
2. **MySQL или MariaDB** — отдельный сервер (OpenServer, Laragon, Docker, установщик с mysql.com и т.д.)
3. Клиент для БД: **MySQL Workbench** (или любой другой — phpMyAdmin не обязателен)

## Запуск сайта

Корень сайта всегда папка **`public/`**.

Встроенный сервер PHP (если `php` в PATH):

```bash
cd C:\Users\wrx666\Desktop\cursovay
php -S localhost:8000 -t public public/index.php
```

Сайт: http://localhost:8000/

Если используете OpenServer / Laragon / другой хостинг — укажите document root на `public/`.

## База данных

### 1. Таблицы

Импортируйте **`sql/create_tables.sql`** через **MySQL Workbench** (см. ниже).

Если часть таблиц уже есть — **`sql/patch_missing.sql`**.

Проверка: http://localhost:8000/db-check.php

### 2. Подключение PHP → MySQL

Файл **`config/database.php`** — ваш `host`, `port`, `user`, `password`, `dbname`:

```php
'host' => '127.0.0.1',   // или localhost
'port' => '3306',
'dbname' => 'rusttweaker',
'user' => 'root',
'password' => 'ваш_пароль',
```

Параметры должны **совпадать** с подключением в MySQL Workbench (тот же user, password, host, port).

### MySQL Workbench — как выполнить SQL

1. Откройте Workbench → подключитесь к своему серверу (то же соединение, что в `database.php`).
2. **File → Open SQL Script** → выберите `sql/create_tables.sql`.
3. Нажмите **молнию (Execute)** — выполнится весь скрипт.
4. Слева в Schemas должна появиться база **`rusttweaker`** и таблицы `users`, `articles`, `subscriptions`…
5. Проверка в Workbench: `SELECT * FROM rusttweaker.users;`

## Страницы

| URL | Описание |
|-----|----------|
| `/` | Главная |
| `/news` | Новости |
| `/register`, `/login`, `/account` | Регистрация и кабинет |
| `/db-check.php` | Проверка БД |

Демо: `admin@rusttweaker.local` / `password`
