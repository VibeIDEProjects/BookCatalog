# Deployment — Деплой (завершено)

> Завершено: 28.05.2026

---

## Что сделано

- [x] Сервер (nginx, PHP 8.2, PostgreSQL 15)
- [x] Деплой на books.abxb.ru
- [x] HTTPS (Let's Encrypt)
- [x] Админ-пользователь
- [x] Шаблоны конфигов

---

## Артефакты

| Файл | Описание |
|------|----------|
| `deploy/nginx/bookcatalog.conf` | Конфиг nginx с HTTPS |
| `deploy/nginx/deploy.sh` | Скрипт деплоя (Linux) |
| `deploy/nginx/deploy.ps1` | Скрипт деплоя (Windows) |
| `deploy/nginx/README.md` | Документация |

---

## Сервисы

- [x] https://books.abxb.ru
- [x] https://books.abxb.ru/room

---

## Админ-пользователь

- Email: `admin@books.abxb.ru`
- Пароль: `Admin123!`
