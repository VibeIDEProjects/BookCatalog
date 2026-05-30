.PHONY: help deploy deploy-docker docker-build docker-up docker-up-build \
        docker-down docker-down-volumes docker-logs docker-logs-app \
        docker-bash docker-ps docker-restart docker-rebuild \
        git-status git-push git-pull \
        yii migrate migrate-down migrate-history migrate-new migrate-create \
        composer-install composer-update composer-require composer-dump \
        backup-db restore-db clean tests shell

APP_NAME  := bookcatalog
DB_USER   := bookcatalog
DB_PASS   := secret
DB_NAME   := bookcatalog
BRANCH    ?= main

# ======================== Main ========================

deploy: ## Запустить деплой через Docker Compose на сервер (флаги в ARGS)
	@bash .vibe/bin/deploy-docker.sh $(ARGS)

deploy-docker: ## То же что deploy (алиас)
	@$(MAKE) deploy ARGS="$(ARGS)"

# ======================== Docker Local ========================

docker-build: ## Собрать образ локально
	docker build -t $(APP_NAME):latest .

docker-up: ## Поднять контейнеры
	docker compose up -d

docker-up-build: ## Поднять с пересборкой
	docker compose up -d --build

docker-down: ## Остановить контейнеры
	docker compose down

docker-down-volumes: ## Остановить и удалить тома БД (осторожно!)
	docker compose down -v

docker-logs: ## Логи всех контейнеров
	docker compose logs -f

docker-logs-app: ## Логи только app-контейнера
	docker compose logs -f $(APP_NAME)

docker-bash: ## Зайти в bash контейнера
	docker compose exec $(APP_NAME) bash

docker-ps: ## Показать запущенные контейнеры
	docker compose ps

docker-restart: ## Перезапустить контейнеры
	docker compose restart

docker-rebuild: ## Пересобрать без кеша и перезапустить
	docker compose build --no-cache
	docker compose up -d --force-recreate

# ======================== Git ========================

git-status: ## Статус репозитория
	git status

git-push: ## Отправить ветку на remote
	@echo "📤 Отправляю ветку $(BRANCH)..."
	git push origin $(BRANCH)

git-pull: ## Подтянуть изменения
	git pull origin $(BRANCH)

# ======================== Yii в контейнере ========================

yii: ## Выполнить Yii-команду (make yii CMD="migrate/create add_isbn")
	docker compose exec $(APP_NAME) php yii $(CMD)

migrate: ## Применить миграции
	docker compose exec $(APP_NAME) php yii migrate --interactive=0

migrate-down: ## Откатить последнюю миграцию
	docker compose exec $(APP_NAME) php yii migrate/down --interactive=0

migrate-history: ## История миграций
	docker compose exec $(APP_NAME) php yii migrate/history

migrate-new: ## Показать новые миграции
	docker compose exec $(APP_NAME) php yii migrate/new

migrate-create: ## Создать миграцию (make migrate-create CMD="create_books_table")
	docker compose exec $(APP_NAME) php yii migrate/create $(CMD)

# ======================== Composer ========================

composer-install: ## composer install
	docker compose exec $(APP_NAME) composer install

composer-update: ## composer update
	docker compose exec $(APP_NAME) composer update

composer-require: ## composer require (make composer-require CMD="vendor/package")
	docker compose exec $(APP_NAME) composer require $(CMD)

composer-dump: ## Перегенерировать autoload
	docker compose exec $(APP_NAME) composer dump-autoload

# ======================== Бэкапы БД ========================

backup-db: ## Бэкап БД в файл
	@TIMESTAMP=$$(date +%Y%m%d_%H%M%S); \
	echo "💾 Бэкаплю БД в backup_$$TIMESTAMP.sql..."; \
	docker compose exec -T mysql mysqldump -u$(DB_USER) -p$(DB_PASS) $(DB_NAME) > backup_$$TIMESTAMP.sql; \
	echo "✅ Сохранено: backup_$$TIMESTAMP.sql"

restore-db: ## Восстановить БД (make restore-db FILE="backup.sql")
	docker compose exec -T mysql mysql -u$(DB_USER) -p$(DB_PASS) $(DB_NAME) < $(FILE)

# ======================== Утилиты ========================

clean: ## Очистить кеши и ассеты
	@echo "🧹 Чищу runtime, assets..."
	rm -rf runtime/* web/assets/* frontend/runtime/* backend/runtime/* frontend/web/assets/* backend/web/assets/*

tests: ## Запустить тесты
	docker compose exec $(APP_NAME) php vendor/bin/codecept run

shell: ## Открыть Yii shell
	docker compose exec $(APP_NAME) php yii shell

# ======================== Default ========================

.DEFAULT_GOAL := help

help: ## Показать эту справку
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | \
	awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-22s\033[0m %s\n", $$1, $$2}'
