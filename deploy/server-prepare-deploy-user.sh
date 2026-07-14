#!/usr/bin/env bash
# 服务器一次性：给部署用户写权限 + 免密执行更新相关命令
# 在服务器上：sudo bash server-prepare-deploy-user.sh
set -euo pipefail

if [[ "$(id -u)" -ne 0 ]]; then
  echo "请用 sudo 运行"
  exit 1
fi

DEPLOY_USER="${1:-ubuntu}"
APP_DIR="${2:-/var/www/zhongqiao}"

echo "==> prepare deploy for user=$DEPLOY_USER app=$APP_DIR"

mkdir -p "$APP_DIR"
# 部署用户写代码，www-data 跑 PHP
chown -R "${DEPLOY_USER}:www-data" "$APP_DIR"
find "$APP_DIR" -type d -exec chmod 775 {} \;
find "$APP_DIR" -type f -exec chmod 664 {} \; 2>/dev/null || true
# storage / bootstrap 必须 www-data 可写
mkdir -p "$APP_DIR"/storage/framework/{cache/data,sessions,views} \
         "$APP_DIR"/storage/logs \
         "$APP_DIR"/storage/app/public \
         "$APP_DIR"/bootstrap/cache
chown -R www-data:www-data "$APP_DIR/storage" "$APP_DIR/bootstrap/cache"
chmod -R ug+rwX "$APP_DIR/storage" "$APP_DIR/bootstrap/cache"
# 让部署用户也能写 storage（同组）
usermod -aG www-data "$DEPLOY_USER" 2>/dev/null || true

SUDOERS_FILE="/etc/sudoers.d/zhongqiao-deploy"
cat > "$SUDOERS_FILE" <<EOF
# zhongqiao CI/CD
${DEPLOY_USER} ALL=(www-data) NOPASSWD: /usr/bin/composer, /usr/bin/php, /usr/bin/php8.1, /usr/bin/php8.2, /usr/bin/php8.3
${DEPLOY_USER} ALL=(root) NOPASSWD: /bin/systemctl reload php8.1-fpm, /bin/systemctl reload php8.2-fpm, /bin/systemctl reload php8.3-fpm, /bin/systemctl reload php-fpm, /bin/chown, /bin/chmod, /bin/mkdir
EOF
chmod 440 "$SUDOERS_FILE"
visudo -cf "$SUDOERS_FILE"

echo "==> done"
echo "请确认 $APP_DIR/.env 已配置 APP_URL=http://你的IP/qztg"
echo "之后 git push 即可自动部署"
