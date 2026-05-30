# Development — Разработка функционала

> Следующий этап после деплоя.

---

## План задач

### 1. Модели и миграции

- [x] Author model + migration
- [x] Book model + migration
- [x] BookAuthor (pivot) model + migration
- [x] Связи в моделях (relations)
- [ ] Применить миграции локально и на сервере (`php yii migrate`)

### 2. Backend (админка /room)

#### AuthorController
- [x] actionIndex — список авторов
- [x] actionCreate — создать
- [x] actionUpdate — редактировать
- [x] actionDelete — удалить
- [x] Views: index, _form, create, update

#### BookController
- [x] actionIndex — список с пагинацией
- [x] actionCreate — создать (с авторами)
- [x] actionUpdate — редактировать
- [x] actionDelete — удалить
- [x] Views: index, _form, create, update

### 3. Frontend (публичная часть /)

#### BookController
- [x] actionIndex — список книг
- [x] actionView — детальная страница

#### AuthorController
- [x] actionIndex — список авторов
- [x] actionView — автор + его книги

#### Pages
- [x] Главная страница
- [x] ТОП 10 авторов (отчёт)

---

## Структура таблиц

```
book
├── id (PK)
├── title (VARCHAR 255)
├── year (INTEGER)
├── description (TEXT)
├── isbn (VARCHAR 20)
├── cover_image (VARCHAR 255)
├── created_at (INTEGER)
└── updated_at (INTEGER)

author
├── id (PK)
├── name (VARCHAR 255)
├── slug (VARCHAR 255)
├── biography (TEXT)
├── photo (VARCHAR 255)
├── created_at (INTEGER)
└── updated_at (INTEGER)

book_author
├── id (PK)
├── book_id (INTEGER, FK)
└── author_id (INTEGER, FK)
```

---

## Созданные файлы (27 шт.)

### Миграции (3)
- `console/migrations/m230620_120001_create_author_table.php`
- `console/migrations/m230620_120002_create_book_table.php`
- `console/migrations/m230620_120003_create_book_author_table.php`

### Модели (6)
- `common/models/Author.php`
- `common/models/Book.php`
- `common/models/BookAuthor.php`
- `common/models/query/AuthorQuery.php`
- `common/models/query/BookQuery.php`
- `common/models/query/BookAuthorQuery.php`

### Backend (11)
- `backend/controllers/AuthorController.php`
- `backend/controllers/BookController.php`
- `backend/models/AuthorSearch.php`
- `backend/models/BookSearch.php`
- `backend/views/author/index.php`
- `backend/views/author/_form.php`
- `backend/views/author/create.php`
- `backend/views/author/update.php`
- `backend/views/author/view.php`
- `backend/views/book/index.php`
- `backend/views/book/_form.php`
- `backend/views/book/create.php`
- `backend/views/book/update.php`
- `backend/views/book/view.php`

### Frontend (7)
- `frontend/controllers/AuthorController.php`
- `frontend/controllers/BookController.php`
- `frontend/views/author/index.php`
- `frontend/views/author/view.php`
- `frontend/views/author/top.php`
- `frontend/views/book/index.php`
- `frontend/views/book/view.php`

---

## Запуск миграций

```bash
php yii migrate
```
