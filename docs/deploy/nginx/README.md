# BookCatalog Deployment

## Структура

```
deploy/nginx/
├── README.md           # Этот файл
├── bookcatalog.conf   # Конфиг nginx для сервера
├── deploy.sh          # Скрипт деплоя (Linux/macOS)
└── deploy.ps1         # Скрипт деплоя (Windows/PowerShell)
```

---

## Быстрый старт

### Первый деплой (на чистый сервер)

1. **Установить зависимости на сервере:**
```bash
ssh bb@abxb.ru
sudo apt-get update && sudo apt-get install -y nginx php8.2-fpm php8.2-cli \
  php8.2-pgsql php8.2-xml php8.2-mbstring php8.2-curl php8.2-gd php8.2-zip postgresql
```

2. **Настроить PostgreSQL:**
```bash
sudo -u postgres psql -c "CREATE USER bookcatalog WITH PASSWORD 'Bc2026Secure!';"
sudo -u postgres psql -c "CREATE DATABASE bookcatalog OWNER bookcatalog;"
```

3. **Скопировать конфиг nginx:**
```bash
# Локально
scp deploy/nginx/bookcatalog.conf bb@abxb.ru:/tmp/
# На сервере
sudo mv /tmp/bookcatalog.conf /etc/nginx/sites-available/
sudo ln -sf /etc/nginx/sites-available/bookcatalog.conf /etc/nginx/sites-enabled/
sudo rm /etc/nginx/sites-enabled/default
sudo nginx -t && sudo systemctl reload nginx
```

4. **Создать директорию:**
```bash
sudo mkdir -p /var/www/bookcatalog
sudo chown -R www-data:www-data /var/www/bookcatalog
```

5. **Задеплоить:**
```bash
# Windows
.\deploy\nginx\deploy.ps1

# Linux/macOS
./deploy/nginx/deploy.sh
```

### Повторный деплой

```powershell
# Windows
.\deploy\nginx\deploy.ps1

# Linux
./deploy/nginx/deploy.sh
```

Или вручную:
```bash
scp -r * bb@abxb.ru:/var/www/bookcatalog/
ssh bb@abxb.ru "cd /var/www/bookcatalog && composer install --no-dev"
ssh bb@abxb.ru "sudo systemctl reload nginx"
```

---

## Конфигурация

### База данных

- **Хост:** localhost
- **БД:** bookcatalog
- **Пользователь:** bookcatalog
- **Пароль:** `Bc2026Secure!`

### Сервер (для справки)

| Параметр | Значение |
|----------|----------|
| SSH | `bb@abxb.ru` |
| Директория | `/var/www/bookcatalog` |
| Frontend | `http://books.abxb.ru` |
| Backend | `http://books.abxb.ru/room` |

---

## Диагностика

```bash
# Статус сервисов
ssh bb@abxb.ru "sudo systemctl status nginx php8.2-fpm postgresql"

# Логи nginx
ssh bb@abxb.ru "sudo tail -50 /var/log/nginx/error.log"
ssh bb@abxb.ru "sudo tail -50 /var/log/nginx/bookcatalog_error.log"

# Логи PHP-FPM
ssh bb@abxb.ru "sudo tail -50 /var/log/php/8.2/fpm/error.log"

# Логи приложения
ssh bb@abxb.ru "tail -50 /var/www/bookcatalog/runtime/logs/app.log"

# Тест конфига nginx
ssh bb@abxb.ru "sudo nginx -t"

# Перезагрузка nginx
ssh bb@abxb.ru "sudo systemctl reload nginx"
```

---

## URL'ы

- **Frontend:** http://books.abxb.ru
- **Backend:** http://books.abxb.ru/room
- **Миграции БД:** `ssh bb@abxb.ru "cd /var/www/bookcatalog && php yii migrate --interactive=0"`

---

## Стек на сервере

- **OS:** Debian 12
- **nginx:** 1.18
- **PHP:** 8.2 (php-fpm)
- **PostgreSQL:** 15