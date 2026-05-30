#!/bin/bash
# deploy-docker.sh — Деплой книжного каталога через Docker Compose на сервер books.abxb.ru
# Использование: ./deploy-docker.sh [--no-cache] [--dry-run] [--skip-migrations] [--skip-backup] [--help]
#
# Переменные окружения:
#   DEPLOY_HOST     — хост для деплоя (по умолчанию root@abxb.ru)
#   DEPLOY_PATH     — путь на сервере (по умолчанию /opt/bookcatalog)
#   DEPLOY_BRANCH   — ветка для деплоя (по умолчанию main)

set -euo pipefail

# === Конфигурация ===
APP_NAME="bookcatalog"
HOST="${DEPLOY_HOST:-root@books.abxb.ru}"
REMOTE_DIR="${DEPLOY_PATH:-/opt/bookcatalog}"
BRANCH="${DEPLOY_BRANCH:-main}"
SERVICE="books"  # имя сервиса в docker-compose.yml (строка 3)

# === Флаги ===
NO_CACHE=""
DRY_RUN=false
SKIP_MIGRATIONS=false
SKIP_BACKUP=false
FORCE=false

usage() {
    echo "Использование: $(basename "$0") [флаги]"
    echo ""
    echo "Флаги:"
    echo "  --no-cache          Пересобрать образы без кеша"
    echo "  --dry-run           Только показать, что будет сделано (без реального деплоя)"
    echo "  --skip-migrations   Пропустить применение миграций БД"
    echo "  --skip-backup       Пропустить бекап БД перед миграциями"
    echo "  --force             Продолжить даже при грязном дереве (без интерактивного запроса)"
    echo "  --help              Показать эту справку"
    exit 0
}

for arg in "$@"; do
    case "$arg" in
        --no-cache)        NO_CACHE="--no-cache" ;;
        --dry-run)         DRY_RUN=true ;;
        --skip-migrations) SKIP_MIGRATIONS=true ;;
        --skip-backup)     SKIP_BACKUP=true ;;
        --force)           FORCE=true ;;
        --help)            usage ;;
        *)                 echo "Неизвестный флаг: $arg"; usage ;;
    esac
done

# === Переход в корень проекта ===
cd "$(dirname "$0")/../.."

# --- Цвета ---
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

log()  { echo -e "${GREEN}[deploy-docker]${NC} $1"; }
warn() { echo -e "${YELLOW}[warn]${NC} $1"; }
error() { echo -e "${RED}[error]${NC} $1"; exit 1; }

# === Вспомогательная: запуск команды в контейнере books на сервере ===
remote_exec() {
    local cmd="$1"
    ssh ${HOST} "cd ${REMOTE_DIR} && docker compose exec -T ${SERVICE} sh -c '$cmd'"
}

# === Заголовок ===
if $DRY_RUN; then
    log "=== DRY-RUN: Деплой Docker-приложения на ${HOST} ==="
else
    log "=== Деплой Docker-приложения на ${HOST} ==="
fi

# --- Проверки ---
log "Шаг 0/6: Проверка окружения..."

# Git-репозиторий
git rev-parse --git-dir >/dev/null 2>&1 || error "Не найден git-репозиторий."

# Чистота рабочего дерева
if ! $DRY_RUN; then
    if ! git diff-index --quiet HEAD -- 2>/dev/null; then
        warn "Рабочее дерево не чистое! Незакоммиченные изменения попадут в деплой."
        echo "Незакоммиченные файлы:"
        git status --short
        echo ""
        if $FORCE; then
            log "--force: продолжаю деплой с грязным деревом..."
        elif [ -t 0 ]; then
            # Интерактивный режим — спрашиваем
            read -r -p "Продолжить деплой? (y/N): " yn
            case "$yn" in
                [yY]|[yY][eE][sS]) log "Ок, деплоим грязное дерево..." ;;
                *) error "Деплой отменён. Закоммитьте или stash-ните изменения." ;;
            esac
        else
            # Нет TTY — автоматически отменяем, если не --force
            error "Нет TTY для подтверждения. Используйте --force для принудительного деплоя грязного дерева."
        fi
    fi
fi

# Переключение на нужную ветку (код деплоится через tar, git pull не нужен)
log "Проверка ветки '${BRANCH}'..."
current_branch=$(git rev-parse --abbrev-ref HEAD 2>/dev/null || echo "?")
log "Текущая ветка: ${current_branch}"
if [ "$current_branch" != "$BRANCH" ]; then
    log "Переключаюсь с '${current_branch}' на '${BRANCH}'..."
    $DRY_RUN || git checkout "$BRANCH"
fi

# git pull не делаем — деплой идёт через tar+ssh (код синхронизируется напрямую)
# remote dokku — push-only bare repo, pull из него невозможен
warn "git pull пропущен (деплой через tar+ssh). Убедитесь, что локальный код актуален."

# Информация о коммите
commit=$(git rev-parse --short HEAD 2>/dev/null || echo "?")
commit_msg=$(git log -1 --pretty=%B 2>/dev/null | head -1 || echo "?")
log "Деплой коммита: ${commit} — ${commit_msg}"

# Проверка Docker на удалённом сервере (не локально!)
log "Проверка Docker на сервере ${HOST}..."
$DRY_RUN || ssh ${HOST} "docker info >/dev/null 2>&1" \
    || error "Docker не работает на сервере ${HOST}. Запустите Docker или проверьте права."

# Проверка docker compose plugin на сервере
log "Проверка docker compose plugin на сервере..."
$DRY_RUN || ssh ${HOST} "docker compose version >/dev/null 2>&1" \
    || error "Плагин 'docker compose' не найден на сервере ${HOST}."

# Доступ к серверу по SSH
ssh -o ConnectTimeout=5 -o BatchMode=yes ${HOST} "echo ok" >/dev/null 2>&1 \
    || warn "SSH-доступ к ${HOST} не проверен (BatchMode). Будет запрошен пароль при rsync."

# --- Шаг 1: Синхронизация кода на сервер ---
log "Шаг 1/6: Синхронизирую код на сервер..."

# rsync недоступен в Windows — используем tar + ssh
TAR_EXCLUDES="--exclude=.git --exclude=vendor --exclude=runtime"
TAR_EXCLUDES="$TAR_EXCLUDES --exclude=backend/runtime --exclude=frontend/runtime --exclude=console/runtime"
TAR_EXCLUDES="$TAR_EXCLUDES --exclude=backend/web/assets --exclude=frontend/web/assets"
TAR_EXCLUDES="$TAR_EXCLUDES --exclude=.env --exclude=docker-compose.override.yml"

# Сохраняем .env и docker-compose.override.yml на сервере,
# удаляем всё остальное, затем извлекаем новый архив
$DRY_RUN || {
    tar czf - $TAR_EXCLUDES . | ssh ${HOST} "
        mkdir -p ${REMOTE_DIR} && cd ${REMOTE_DIR}
        # Сохраняем .env и override, если есть
        for f in .env docker-compose.override.yml; do
            [ -f \"\$f\" ] && cp \"\$f\" /tmp/\$(basename \"\$f\").bak 2>/dev/null || true
        done
        # Удаляем старые файлы
        find . -maxdepth 1 ! -name '.' ! -name '..' -exec rm -rf {} + 2>/dev/null || true
        # Извлекаем новый код
        tar xzf -
        # Восстанавливаем сохранённые файлы
        for f in .env docker-compose.override.yml; do
            [ -f /tmp/\$(basename \"\$f\").bak ] && cp /tmp/\$(basename \"\$f\").bak \"\$f\" 2>/dev/null || true
        done
    "
}

log "Код синхронизирован в ${REMOTE_DIR} (tar+ssh)."

# --- Шаг 2: Сборка Docker-образов на сервере ---
log "Шаг 2/6: Собираю Docker-образы на сервере... (${NO_CACHE:-с кешем})"
$DRY_RUN || ssh ${HOST} "cd ${REMOTE_DIR} && docker compose build ${NO_CACHE}"

# --- Шаг 3: Запуск контейнеров ---
log "Шаг 3/6: Запускаю контейнеры..."
$DRY_RUN || ssh ${HOST} "cd ${REMOTE_DIR} && docker compose up -d --remove-orphans"

	# --- Шаг 3.5: Ожидание готовности books-контейнера ---
if ! $DRY_RUN; then
    log "Шаг 3.5/6: Ожидание запуска контейнера '${SERVICE}'..."
    max_wait=120
    waited=0
    interval=5
    while [ $waited -lt $max_wait ]; do
        if ssh ${HOST} "cd ${REMOTE_DIR} && docker compose ps --status running ${SERVICE} 2>/dev/null | grep -q 'Up'"; then
            if ssh ${HOST} "cd ${REMOTE_DIR} && docker compose exec -T ${SERVICE} php -v >/dev/null 2>&1"; then
                log "Контейнер '${SERVICE}' готов (ждали ${waited}с)."
                break
            fi
        fi
        sleep $interval
        waited=$((waited + interval))
    done
    if [ $waited -ge $max_wait ]; then
        error "Контейнер '${SERVICE}' не запустился за ${max_wait}с. Проверьте логи: ssh ${HOST} 'cd ${REMOTE_DIR} && docker compose logs ${SERVICE}'"
    fi
fi


# --- Шаг 4: Composer-зависимости (уже установлены при сборке образа) ---
log "Шаг 4/6: Composer-зависимости уже установлены в Docker-образе (composer install --no-dev). Пропускаю."

# --- Шаг 5: Бекап БД (опционально) ---
if ! $DRY_RUN && ! $SKIP_BACKUP; then
    log "Шаг 5/6: Бекап БД перед миграциями..."
    if remote_exec "php yii backup/create --silent 2>/dev/null" 2>/dev/null; then
        log "Бекап БД создан через Yii."
    else
        warn "Команда backup/create не найдена. Пропускаю бекап (используйте --skip-backup чтобы убрать предупреждение)."
    fi
else
    log "Шаг 5/6: Бекап БД пропущен (--skip-backup или dry-run)."
fi

# --- Шаг 6: Миграции БД ---
if ! $SKIP_MIGRATIONS; then
    log "Шаг 6/6: Запускаю миграции..."
    $DRY_RUN || remote_exec "php yii migrate --interactive=0"
else
    log "Шаг 6/6: Миграции пропущены (--skip-migrations)."
fi

# --- Финал ---
if $DRY_RUN; then
    log "=== DRY-RUN завершён (ничего не менялось) ==="
    log "Коммит, который был бы задеплоен: ${commit} — ${commit_msg}"
else
    log "Деплой завершён! Проверяю статус контейнеров:"
    ssh ${HOST} "cd ${REMOTE_DIR} && docker compose ps"
    echo ""
    log "=== Деплой завершён успешно ==="
    log "Коммит: ${commit} — ${commit_msg}"
    log "Приложение доступно по адресу: http://books.abxb.ru"
fi
