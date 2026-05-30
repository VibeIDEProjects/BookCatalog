#!/bin/bash
# deploy.sh — Деплой книжного каталога на Dokku (books.abxb.ru)

set -e

APP_NAME="books-abxb"
BRANCH="main"
REMOTE="dokku"

# --- Цвета ---
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

log() { echo -e "${GREEN}[deploy]${NC} $1"; }
warn() { echo -e "${YELLOW}[warn]${NC} $1"; }
error() { echo -e "${RED}[error]${NC} $1"; exit 1; }

# --- Проверки ---
[ -d ".git" ] || error "Это не Git-репозиторий. Запустите git init"
command -v git >/dev/null 2>&1 || error "Git не установлен"

log "Начинаем деплой $APP_NAME..."

# --- Пуш ---
log "Пуш в dokku..."
git push "$REMOTE" "$BRANCH" --force 2>&1 | tail -20

log "Деплой завершён! books.abxb.ru"

# --- Проверка (опционально) ---
read -p "Проверить статус app? (y/n) " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    ssh root@abxb.ru "dokku ps:status $APP_NAME"
fi
