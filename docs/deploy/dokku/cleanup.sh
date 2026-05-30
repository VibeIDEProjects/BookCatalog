#!/bin/bash
# cleanup-dokku.sh — Удаление Dokku-приложения и очистка образов с сервера books.abxb.ru

set -e

SSH_HOST="books.abxb.ru"
APP_NAME="books-abxb"

RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

log() { echo -e "${GREEN}[cleanup]${NC} $1"; }
warn() { echo -e "${YELLOW}[warn]${NC} $1"; }

log "Подключаюсь к серверу ${SSH_HOST} для удаления Dokku-приложения ${APP_NAME}..."

ssh -t "${SSH_HOST}" bash -c "
echo '=== Удаление Dokku-приложения ==='

# 1. Уничтожаем приложение (удалит контейнеры, volumes, но не образ)
if dokku apps:exists '${APP_NAME}'; then
    echo '[1/4] Уничтожаю приложение...'
    dokku apps:destroy '${APP_NAME}' --force
    echo 'Готово: приложение удалено.'
else
    echo '[1/4] Приложение не найдено, пропускаю.'
fi

# 2. Чистим Docker-образы, связанные с приложением
echo '[2/4] Удаляю образы, связанные с приложением...'
IMAGES=\$(docker images --filter 'reference=dokku/${APP_NAME}*' -q)
if [ -n \"\$IMAGES\" ]; then
    docker rmi -f \$IMAGES
    echo 'Готово: образы удалены.'
else
    echo 'Образы не найдены, пропускаю.'
fi

# 3. Чистим dangling образы (общая очистка)
echo '[3/4] Удаляю dangling образы (общая очистка)...'
docker image prune -f

# 4. Чистим старые тома (volumes), если остались
echo '[4/4] Удаляю неиспользуемые тома...'
docker volume prune -f

echo ''
echo '=== Очистка завершена ==='
"

log "Dokku-приложение ${APP_NAME} удалено с сервера."
log "Место освобождено. Можно деплоить через Docker."
echo ""
log "Дальше: запусти ./deploy-docker.sh"
