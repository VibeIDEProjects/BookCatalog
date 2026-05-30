# База знаний проекта

## Стек технологий

- **Фреймворк:** Yii2 (v2.0.54)
- **Шаблон:** Advanced (frontend/backend/common)
- **PHP:** >= 8.2
- **UI:** Bootstrap 5 (yiisoft/yii2-bootstrap5)
- **Почта:** Symfony Mailer (yiisoft/yii2-symfonymailer)
- **БД:** PostgreSQL 15
- **Веб-сервер:** nginx + php-fpm + Let's Encrypt
- **Тесты:** Codeception
- **Статический анализ:** PHPStan

---

## Ключевые пакеты

### Основные зависимости

| Пакет | Версия | Назначение |
|-------|--------|------------|
| yiisoft/yii2 | ~2.0.54 | Фреймворк |
| yiisoft/yii2-bootstrap5 | ~2.0.2 | Bootstrap 5 |
| yiisoft/yii2-symfonymailer | ~2.0.3 | Почта через SMTP |

### Dev-зависимости

| Пакет | Версия | Назначение |
|-------|--------|------------|
| codeception/codeception | ^5.0 | Тестирование |
| phpstan/phpstan | ^2.1 | Статический анализ |
| yiisoft/yii2-debug | ~2.1.0 | Отладка |
| yiisoft/yii2-gii | ~2.2.0 | Генерация кода |

---

## Директории

- `backend/` — админская часть
- `frontend/` — пользовательская часть
- `common/` — общий код (models, components, config)
- `console/` — консольные команды
- `environments/` — конфиги для разных окружений
- `bin/` — скрипты проекта
- `docs/` — документация

---

## 🖥️ Сервер

| Параметр | Значение |
|----------|----------|
| Хост | `bb@abxb.ru` |
| SSH | `ssh bb@abxb.ru` |
| Директория | `/var/www/bookcatalog` |
| ОС | Debian 12 |

### Стек на сервере

| Компонент | Версия | Служба |
|-----------|--------|--------|
| nginx | 1.22 | `systemctl status nginx` |
| PHP | 8.2 | `php -v` |
| php-fpm | 8.2 | `systemctl status php8.2-fpm` |
| PostgreSQL | 15 | `systemctl status postgresql` |
| Certbot | latest | `certbot --version` |

### Быстрая проверка статуса

```bash
ssh bb@abxb.ru "systemctl is-active nginx php8.2-fpm postgresql"
```

---

## 🗄️ База данных

| Параметр | Значение |
|----------|----------|
| Хост | localhost |
| Порт | 5432 |
| База | `bookcatalog` |
| Пользователь | `bookcatalog` |
| Пароль | `Bc2026Secure!` |

### Таблицы

- `migration` — миграции Yii
- `user` — пользователи

### Подключение

```bash
# Через pg_hba.conf peer auth (на сервере)
sudo -u postgres psql -d bookcatalog

# Через TCP + пароль
PGPASSWORD=Bc2026Secure! psql -U bookcatalog -d bookcatalog -h 127.0.0.1
```

---

## 🌐 URL'ы

| Сервис | URL | Статус |
|--------|-----|--------|
| Frontend | https://books.abxb.ru | ✅ |
| Backend (админка) | https://books.abxb.ru/room | ✅ |

---

## 🔐 HTTPS / SSL

### Сертификат

- **Провайдер:** Let's Encrypt (Certbot)
- **Расположение:** `/etc/letsencrypt/live/books.abxb.ru/`
- **Автопродление:** настроено через cron

### Проверка SSL

```bash
ssh bb@abxb.ru "sudo certbot certificates"
ssh bb@abxb.ru "sudo certbot renew --dry-run"
```

### Перевыпуск сертификата (если нужно)

```bash
ssh bb@abxb.ru "sudo certbot certonly --nginx -d books.abxb.ru"
```

---

## 👤 Админ-пользователь

| Параметр | Значение |
|----------|----------|
| Email | `admin@books.abxb.ru` |
| Пароль | `Admin123!` |
| Статус | Активен |
| Роль | Администратор |

**URL входа:** https://books.abxb.ru/room

---

## 🚀 Деплой

### Структура файлов для деплоя

```
deploy/nginx/
├── README.md           # Документация по деплою
├── bookcatalog.conf    # Конфиг nginx (с HTTPS)
├── deploy.sh           # Скрипт для Linux/macOS
└── deploy.ps1          # Скрипт для Windows
```

### Команды деплоя

```powershell
# Windows
.\docs\deploy\nginx\deploy.ps1

# Linux
./docs/deploy/nginx/deploy.sh
```

### Вручную

```bash
# Копирование файлов
scp -r * bb@abxb.ru:/var/www/bookcatalog/

# Composer
ssh bb@abxb.ru "cd /var/www/bookcatalog && composer install --no-dev"

# Рестарт nginx
ssh bb@abxb.ru "sudo systemctl reload nginx"
```

### Миграции БД

```bash
ssh bb@abxb.ru "cd /var/www/bookcatalog && php yii migrate --interactive=0"
```

### ⚡ Важное правило

**Все миграции и проверка сделанного выполняются СРАЗУ на сервере.**
После применения миграций или изменений — проверить результат на боевом сервере (books.abxb.ru), а не только локально.

---

## 🔍 Диагностика

### Логи

```bash
# nginx
ssh bb@abxb.ru "sudo tail -50 /var/log/nginx/bookcatalog_error.log"

# PHP-FPM
ssh bb@abxb.ru "sudo tail -50 /var/log/php/8.2/fpm/error.log"

# Приложение
ssh bb@abxb.ru "tail -50 /var/www/bookcatalog/runtime/logs/app.log"
```

### Тест конфига nginx

```bash
ssh bb@abxb.ru "sudo nginx -t"
```

### Рестарт служб

```bash
ssh bb@abxb.ru "sudo systemctl restart nginx php8.2-fpm postgresql"
```

### Очистка кэша Yii

```bash
ssh bb@abxb.ru "cd /var/www/bookcatalog && php yii cache/flush-all"
```

---

## 📂 Конфиги

| Файл | Описание |
|------|----------|
| `docs/deploy/nginx/bookcatalog.conf` | Конфиг nginx (с HTTPS редиректом) |
| `common/config/main-local.php` | Подключение к БД |
| `.env` | Переменные окружения |
| `/etc/letsencrypt/` | SSL сертификаты (на сервере) |

---

## 🔒 Безопасность

### Что настроено

- ✅ HTTPS (Let's Encrypt)
- ✅ Пароли в `.env` (не в git)
- ✅ Директории `runtime`, `assets` доступны для записи
- ✅ Скрытые файлы запрещены

### Рекомендации

- [ ] Настроить firewall (ufw)
- [ ] Ограничить доступ к `/room` по IP
- [ ] Настроить бэкапы PostgreSQL
- [ ] Включить двухфакторную аутентификацию

---

## 🆘 Если что-то сломалось

1. **Сайт не открывается:**
   ```bash
   ssh bb@abxb.ru "sudo systemctl status nginx"
   ssh bb@abxb.ru "sudo tail -30 /var/log/nginx/error.log"
   ```

2. **Белый экран / ошибка 500:**
   ```bash
   ssh bb@abxb.ru "tail -50 /var/www/bookcatalog/runtime/logs/app.log"
   ```

3. **Ошибка подключения к БД:**
   ```bash
   ssh bb@abxb.ru "PGPASSWORD=Bc2026Secure! psql -U bookcatalog -d bookcatalog -h 127.0.0.1 -c 'SELECT 1;'"
   ```

4. **nginx не видит PHP:**
   ```bash
   ssh bb@abxb.ru "ls -la /run/php/php8.2-fpm.sock"
   ssh bb@abxb.ru "sudo systemctl status php8.2-fpm"
   ```

5. **SSL ошибка:**
   ```bash
   ssh bb@abxb.ru "sudo certbot certificates"
   ssh bb@abxb.ru "sudo certbot renew --dry-run"
   ```

---

## 🗺️ Роадмап

| Раздел | Путь | Статус |
|--------|------|--------|
| Деплой | [`docs/roadmap/deployment/`](./roadmap/deployment/) | ✅ Завершено |
| Разработка | [`docs/roadmap/development/`](./roadmap/development/) | ⏳ TODO |
| Будущее | [`docs/roadmap/future/`](./roadmap/future/) | ⏳ TODO |

Обзор: [`docs/roadmap.md`](./roadmap.md) |
Текущие цели: [`goals.md`](../goals.md)

```