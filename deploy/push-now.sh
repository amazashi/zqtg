#!/usr/bin/env bash
# 本机一键部署（不经过 GitHub）
# 用法：bash deploy/push-now.sh ubuntu@43.139.191.19
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
TARGET="${1:-${DEPLOY_USER:-ubuntu}@${DEPLOY_HOST:-}}"
APP_PATH="${DEPLOY_PATH:-/var/www/zhongqiao}"
SSH_PORT="${DEPLOY_PORT:-22}"

if [[ "$TARGET" != *@* ]]; then
  echo "用法: bash deploy/push-now.sh ubuntu@43.139.191.19"
  exit 1
fi

echo "==> rsync -> ${TARGET}:${APP_PATH}"
ssh -p "$SSH_PORT" "$TARGET" "mkdir -p '${APP_PATH}'"

rsync -az --delete \
  -e "ssh -p ${SSH_PORT}" \
  --exclude='.env' \
  --exclude='vendor/' \
  --exclude='node_modules/' \
  --exclude='database/database.sqlite' \
  --exclude='storage/logs/' \
  --exclude='storage/framework/cache/data/' \
  --exclude='storage/framework/sessions/' \
  --exclude='storage/framework/views/' \
  --exclude='storage/app/public/' \
  --exclude='bootstrap/cache/*.php' \
  --exclude='.git/' \
  "$ROOT/backend/" "${TARGET}:${APP_PATH}/"

rsync -az -e "ssh -p ${SSH_PORT}" \
  "$ROOT/deploy/remote-update.sh" "${TARGET}:${APP_PATH}/deploy-remote-update.sh"

ssh -p "$SSH_PORT" "$TARGET" "chmod +x '${APP_PATH}/deploy-remote-update.sh' && APP_DIR='${APP_PATH}' bash '${APP_PATH}/deploy-remote-update.sh'"

echo "==> done → http://43.139.191.19/qztg/"
