#!/usr/bin/env bash
# 一键启动脚本（Git Bash / Laragon 环境）
set -e
ROOT="$(cd "$(dirname "$0")" && pwd)"
export PATH="/d/software/laragon/bin/php/php-8.1.10-Win32-vs16-x64:/d/software/laragon/bin/composer:$PATH"

cd "$ROOT/backend"

if [ ! -f vendor/autoload.php ]; then
  echo ">> composer install..."
  composer install --no-interaction
fi

if [ ! -f .env ]; then
  cp .env.example .env
  # write sqlite path
  cat > .env <<EOF
APP_NAME="江苏省常州高级中学"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=Asia/Shanghai
APP_URL=http://127.0.0.1:8000
APP_LOCALE=zh_CN
APP_FALLBACK_LOCALE=zh_CN
LOG_CHANNEL=stack
LOG_LEVEL=debug
DB_CONNECTION=sqlite
DB_DATABASE=$ROOT/backend/database/database.sqlite
SESSION_DRIVER=file
SESSION_LIFETIME=120
FILESYSTEM_DISK=public
QUEUE_CONNECTION=sync
CACHE_STORE=file
CACHE_DRIVER=file
MAIL_MAILER=log
EOF
  : > database/database.sqlite
  php artisan key:generate --force
  php artisan migrate --seed --force
  php artisan storage:link || true
fi

echo ">> 启动 http://127.0.0.1:8000  (后台 /admin  admin/admin123)"
php artisan serve --host=127.0.0.1 --port=8000
