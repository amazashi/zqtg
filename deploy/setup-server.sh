#!/usr/bin/env bash
# Ubuntu 22.04 一键装环境（在服务器上执行）
# 用法：bash setup-server.sh
set -euo pipefail

if [[ "$(id -u)" -ne 0 ]]; then
  echo "请用 root 或 sudo 运行：sudo bash setup-server.sh"
  exit 1
fi

export DEBIAN_FRONTEND=noninteractive
apt update
apt -y upgrade
apt -y install nginx php8.1-fpm php8.1-cli php8.1-common \
  php8.1-mbstring php8.1-xml php8.1-curl php8.1-zip php8.1-gd \
  php8.1-sqlite3 php8.1-mysql php8.1-bcmath unzip curl git sqlite3

if ! command -v composer >/dev/null 2>&1; then
  curl -sS https://getcomposer.org/installer | php
  mv composer.phar /usr/local/bin/composer
fi

mkdir -p /var/www
systemctl enable nginx php8.1-fpm
systemctl restart php8.1-fpm nginx

echo
echo "环境安装完成。"
echo "下一步："
echo "  1) 上传代码到 /var/www/zhongqiao"
echo "  2) 按 deploy/README.md 配置 .env / migrate / seed"
echo "  3) 配置 Nginx：cp deploy/nginx.conf /etc/nginx/sites-available/zhongqiao"
echo
php -v
composer -V
nginx -v
