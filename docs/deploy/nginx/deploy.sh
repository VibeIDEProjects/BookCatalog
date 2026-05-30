#!/bin/bash
# Deploy BookCatalog to server books.abxb.ru
# Usage: ./deploy.sh

set -e

SERVER="bb@abxb.ru"
REMOTE_DIR="/var/www/bookcatalog"
LOCAL_DIR="$(cd "$(dirname "$0")/../.." && pwd)"

echo "=== BookCatalog Deploy ==="
echo "Server: $SERVER"
echo "Remote: $REMOTE_DIR"
echo ""

# 1. Check connection
echo "[1/6] Checking SSH..."
ssh -o ConnectTimeout=10 $SERVER "echo 'SSH OK'" || { echo "SSH failed!"; exit 1; }

# 2. Create dir if not exists
echo "[2/6] Creating directories..."
ssh $SERVER "sudo mkdir -p $REMOTE_DIR && sudo chown -R www-data:www-data $REMOTE_DIR"

# 3. Sync files (exclude vendor, node_modules, .git)
echo "[3/6] Syncing files..."
rsync -avz --progress \
  --exclude='vendor/' \
  --exclude='node_modules/' \
  --exclude='.git/' \
  --exclude='.env' \
  --exclude='runtime/' \
  --exclude='web/assets/' \
  "$LOCAL_DIR/" "$SERVER:$REMOTE_DIR/"

# 4. Install composer deps on server
echo "[4/6] Composer install..."
ssh $SERVER "cd $REMOTE_DIR && composer install --no-dev --optimize-autoloader --no-interaction"

# 5. Set permissions
echo "[5/6] Setting permissions..."
ssh $SERVER "sudo chown -R www-data:www-data $REMOTE_DIR && sudo chmod -R 755 $REMOTE_DIR"
ssh $SERVER "sudo chmod -R 777 $REMOTE_DIR/runtime $REMOTE_DIR/frontend/web/assets $REMOTE_DIR/backend/web/assets 2>/dev/null || true"

# 6. Run migrations
echo "[6/6] Running migrations..."
ssh $SERVER "cd $REMOTE_DIR && php yii migrate --interactive=0"

# Reload nginx
echo ""
echo "Reloading nginx..."
ssh $SERVER "sudo systemctl reload nginx"

echo ""
echo "=== Deploy Complete! ==="
echo "Frontend: http://books.abxb.ru"
echo "Backend:  http://books.abxb.ru/room"