#!/usr/bin/env bash
# 服务器端更新脚本（GitHub Actions 或本机 push-now 调用）
# 手动：APP_DIR=/var/www/zhongqiao bash /var/www/zhongqiao/deploy-remote-update.sh
set -euo pipefail

APP_DIR="${APP_DIR:-/var/www/zhongqiao}"
cd "$APP_DIR"

echo "==> [$(date '+%F %T')] deploy start: $APP_DIR"

# 需要写 storage 的用户：优先 www-data，否则当前用户
if id www-data >/dev/null 2>&1; then
  WEB_USER="www-data"
else
  WEB_USER="$(id -un)"
fi

run_as_web() {
  if [[ "$(id -un)" == "$WEB_USER" ]]; then
    "$@"
  elif command -v sudo >/dev/null 2>&1 && sudo -n -u "$WEB_USER" true 2>/dev/null; then
    sudo -n -u "$WEB_USER" "$@"
  elif command -v sudo >/dev/null 2>&1; then
    sudo -u "$WEB_USER" "$@"
  else
    "$@"
  fi
}

# 权限：保证 web 用户能写缓存/日志
if command -v sudo >/dev/null 2>&1; then
  sudo mkdir -p \
    storage/framework/{cache/data,sessions,views} \
    storage/logs \
    storage/app/public \
    bootstrap/cache \
    database 2>/dev/null || true
  sudo chown -R "${WEB_USER}:${WEB_USER}" storage bootstrap/cache 2>/dev/null || \
    chown -R "${WEB_USER}:${WEB_USER}" storage bootstrap/cache 2>/dev/null || true
  sudo chmod -R ug+rwX storage bootstrap/cache 2>/dev/null || \
    chmod -R ug+rwX storage bootstrap/cache 2>/dev/null || true
fi

if [[ ! -f .env ]]; then
  echo "ERROR: $APP_DIR/.env 不存在。请先手动部署一次并写好 .env"
  exit 1
fi

echo "==> composer install"
if command -v composer >/dev/null 2>&1; then
  run_as_web composer install --no-dev --optimize-autoloader --no-interaction
else
  echo "ERROR: composer 未安装"
  exit 1
fi

echo "==> artisan migrate"
run_as_web php artisan migrate --force

echo "==> storage:link"
run_as_web php artisan storage:link 2>/dev/null || true

echo "==> rebuild caches"
run_as_web php artisan optimize:clear 2>/dev/null || {
  run_as_web php artisan config:clear || true
  run_as_web php artisan route:clear || true
  run_as_web php artisan view:clear || true
  run_as_web php artisan cache:clear 2>/dev/null || true
}
run_as_web php artisan config:cache
run_as_web php artisan route:cache
run_as_web php artisan view:cache

# 重载 PHP-FPM
if command -v systemctl >/dev/null 2>&1; then
  if sudo -n systemctl reload php8.1-fpm 2>/dev/null; then
    echo "==> php8.1-fpm reloaded"
  elif sudo -n systemctl reload php8.2-fpm 2>/dev/null; then
    echo "==> php8.2-fpm reloaded"
  elif sudo -n systemctl reload php8.3-fpm 2>/dev/null; then
    echo "==> php8.3-fpm reloaded"
  else
    echo "==> skip php-fpm reload（可配置免密 sudo systemctl reload php8.1-fpm）"
  fi
fi

echo "==> [$(date '+%F %T')] deploy done"
