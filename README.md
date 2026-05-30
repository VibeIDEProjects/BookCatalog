# 📚 BookCatalog

**Тестовое задание** — книжный каталог на Yii2 Advanced.

---

## 🚀 Быстрый старт

```bash
# 1. Клонировать
git clone <url>
cd BookCatalog

# 2. Накатить миграции
php yii migrate

# 3. Загрузить тестовые данные (если есть)
php yii migrate --migrationPath=@console/migrations
```

---

## 🧱 Стек

| Компонент           | Версия / Название        |
|---------------------|--------------------------|
| **PHP**             | 8.2                      |
| **Фреймворк**       | Yii 2 Advanced           |
| **База данных**     | PostgreSQL 15            |
| **Веб-сервер**      | Nginx                    |
| **HTTPS**           | Let's Encrypt / Certbot  |
| **Деплой**          | Git + `scp`              |

---

## 🏗 Архитектура

Проект — Yii2 Advanced Template (стандартная структура):

```
BookCatalog/
├── common/              # Общая логика (модели, helpers)
│   ├── config/          # main.php + main-local.php (БД, mailer)
│   └── models/          # Author, Book, BookAuthor, User
├── backend/             # Админ-панель
│   ├── config/          # main.php (все настройки, кроме секретов)
│   ├── controllers/     # SiteController, BookController, AuthorController
│   └── views/           # CRUD-формы и списки
├── frontend/            # Публичная часть
│   ├── config/          # main.php (все настройки, кроме секретов)
│   ├── controllers/     # SiteController, BookController, AuthorController
│   └── views/           # Публичные страницы (index, view)
├── console/             # Консольные команды / миграции
├── migrations/          # Миграции БД
├── docs/                # Документация
├── environments/        # Yii2 environments
└── requirements.php     # Проверка требований
```

### 📍 Префиксы URL

| Часть         | URL                    | Назначение                  |
|---------------|------------------------|-----------------------------|
| **Frontend**  | `https://books.abxb.ru/` | Публичный каталог          |
| **Backend**   | `https://books.abxb.ru/room/` | Админ-панель (CRUD)  |

---

## 🧩 Модели

- **Author** — автор (`id`, `name`, `bio`, `birth_date`, `photo_url`)
- **Book** — книга (`id`, `title`, `description`, `publication_year`, `cover_url`, `isbn`)
- **BookAuthor** — связь «многие ко многим» (`book_id`, `author_id`, `sort_order`)

---

## 🔐 Админ-панель (`/room`)

Доступна только авторизованным пользователям.

| URL                          | Описание                          |
|------------------------------|-----------------------------------|
| `/room`                      | Главная (редирект на логин)       |
| `/room/book`                 | Список книг (CRUD)                |
| `/room/author`               | Список авторов (CRUD)             |
| `/room/site/login`           | Вход                              |
| `/room/site/logout`          | Выход                             |

Контроллеры:
- `backend\controllers\BookController` — полный CRUD (index, view, create, update, delete)
- `backend\controllers\AuthorController` — полный CRUD

---

## 🌐 Публичная часть

| URL                    | Описание                          |
|------------------------|-----------------------------------|
| `/`                    | Главная                           |
| `/book`                | Список книг                       |
| `/book/<id>`           | Карточка книги                    |
| `/author`              | Топ-авторы                        |
| `/author/<id>`         | Профиль автора                    |
| `/site/about`          | О проекте                         |
| `/site/contact`        | Контакты                          |
| `/site/signup`         | Регистрация                       |
| `/site/login`          | Вход                              |

---

## 🐘 База данных

- **Движок**: PostgreSQL 15
- **Имя**: `bookcatalog`
- **Пользователь**: `bookcatalog`
- **DSN**: `pgsql:host=localhost;dbname=bookcatalog`

Подключение настраивается в `common/config/main-local.php` (не коммитится, `.gitignore`).  
Шаблон — `common/config/main-local.php` после `composer init` / `php init`.

---

## 📦 Деплой

### Требования к серверу

- PHP 8.2+ (с `pgsql`, `mbstring`, `intl`, `gd`, `curl`)
- PostgreSQL 15+
- Nginx
- Composer (глобально или локально)

### Процесс (вручную, через `scp`)

```bash
# 1. Собрать изменения
git pull

# 2. Залить на сервер
scp -r ./ backend/config/main.php bb@abxb.ru:/var/www/bookcatalog/backend/config/
scp -r ./ frontend/config/main.php bb@abxb.ru:/var/www/bookcatalog/frontend/config/
# ... и т.д.

# 3. Очистить кеш
ssh bb@abxb.ru "sudo rm -rf /var/www/bookcatalog/backend/runtime/cache/*"
ssh bb@abxb.ru "sudo rm -rf /var/www/bookcatalog/frontend/runtime/cache/*"
```

### Nginx

Пример конфига — `docs/deploy/nginx/site.conf`.  
Основные моменты:

- Корень frontend → `/var/www/bookcatalog/frontend/web`
- Корень backend → `/var/www/bookcatalog/backend/web` (префикс `/room`)
- Статика отдаётся напрямую, PHP через `php-fpm`
- HTTPS через Let's Encrypt

---

## 📁 Документация

| Файл                            | О чём                             |
|---------------------------------|-----------------------------------|
| `docs/knowledge.md`             | База знаний, архитектура, стек    |
| `docs/idea.md`                  | Исходное ТЗ (тестовое задание)    |
| `docs/roadmap.md`               | План развития, статусы            |
| `docs/deploy/nginx/README.md`   | Подробная инструкция по деплою    |
| `docs/deploy/docker/`           | Docker-compose для локальной разработки |

---

## 🛠 Полезные команды

```bash
# Миграции
php yii migrate                                 # Накатить
php yii migrate/down                            # Откатить последнюю

# Генерация CRUD (Gii)
# http://localhost:8080/room/gii

# Очистка кеша
rm -rf backend/runtime/cache/*
rm -rf frontend/runtime/cache/*

# Проверка требований
php requirements.php
```
