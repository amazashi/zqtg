#!/usr/bin/env bash
# 在本机 Git Bash 执行：打包 backend 并 scp 到服务器
# 用法：
#   bash deploy/pack-and-upload.sh ubuntu@公网IP
set -euo pipefail

TARGET="${1:-}"
if [[ -z "$TARGET" ]]; then
  echo "用法: bash deploy/pack-and-upload.sh ubuntu@你的公网IP"
  exit 1
fi

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

OUT="zhongqiao-backend-$(date +%Y%m%d%H%M).tar.gz"
echo ">> 打包 backend（排除 vendor）..."
tar --exclude='backend/vendor' \
    --exclude='backend/node_modules' \
    --exclude='backend/storage/logs/*' \
    --exclude='backend/storage/framework/cache/data/*' \
    --exclude='backend/storage/framework/sessions/*' \
    --exclude='backend/storage/framework/views/*' \
    --exclude='backend/.env' \
    -czf "$OUT" backend

echo ">> 上传到 $TARGET ..."
scp "$OUT" "$TARGET":~/
echo ">> 完成: ~/$OUT"
echo
echo "服务器上执行："
echo "  sudo mkdir -p /var/www"
echo "  sudo tar -xzf ~/$OUT -C /var/www"
echo "  sudo rm -rf /var/www/zhongqiao && sudo mv /var/www/backend /var/www/zhongqiao"
echo "  sudo chown -R www-data:www-data /var/www/zhongqiao"
echo "  # 然后按 deploy/README.md 第 4 步配置"
