# CI/CD 自动部署

推代码到 GitHub → Actions 自动更新服务器。  
站点：`http://43.139.191.19/qztg/`

---

## 你以后怎么用

```bash
# 改完代码
git add .
git commit -m "更新内容"
git push origin main
```

等 1～2 分钟，打开网站即可。  
也可在 GitHub → **Actions** → **Deploy to Server** → **Run workflow** 手动跑。

---

## 一次性配置（只做一次）

### ① 初始化 Git 并推到 GitHub

本机：

```bash
cd /e/parttime-job/czedu

git init
git add .
git commit -m "init: 中侨同高门户 + CI/CD"

# 浏览器打开 github.com → New repository（不要勾选 README）
# 假设仓库为 https://github.com/你的用户名/zhongqiao.git

git branch -M main
git remote add origin https://github.com/你的用户名/zhongqiao.git
git push -u origin main
```

### ② 生成部署密钥

本机 Git Bash：

```bash
cd /e/parttime-job/czedu
ssh-keygen -t ed25519 -C "github-actions-deploy" -f ./deploy_key -N ""
```

得到：

- `deploy_key`（私钥 → GitHub Secrets）
- `deploy_key.pub`（公钥 → 服务器）

**不要把 `deploy_key` 提交进 Git。**

### ③ 公钥写入服务器

```bash
type deploy_key.pub | ssh ubuntu@43.139.191.19 "mkdir -p ~/.ssh && chmod 700 ~/.ssh && cat >> ~/.ssh/authorized_keys && chmod 600 ~/.ssh/authorized_keys"
```

测试：

```bash
ssh -i deploy_key ubuntu@43.139.191.19 "echo ok"
```

### ④ 服务器准备目录权限（一次）

先保证站点已能手动打开。然后：

```bash
# 把 server-prepare-deploy-user.sh 拷上去后：
sudo bash server-prepare-deploy-user.sh ubuntu /var/www/zhongqiao
```

或手动：

```bash
sudo chown -R ubuntu:www-data /var/www/zhongqiao
sudo chmod -R ug+rwX /var/www/zhongqiao
sudo chown -R www-data:www-data /var/www/zhongqiao/storage /var/www/zhongqiao/bootstrap/cache

sudo tee /etc/sudoers.d/zhongqiao-deploy >/dev/null <<'EOF'
ubuntu ALL=(www-data) NOPASSWD: /usr/bin/composer, /usr/bin/php, /usr/bin/php8.1
ubuntu ALL=(root) NOPASSWD: /bin/systemctl reload php8.1-fpm, /bin/chown, /bin/chmod, /bin/mkdir
EOF
sudo chmod 440 /etc/sudoers.d/zhongqiao-deploy
```

确认 `.env`：

```env
APP_URL=http://43.139.191.19/qztg
SESSION_PATH=/qztg
APP_ENV=production
APP_DEBUG=false
```

### ⑤ GitHub Secrets

仓库 → **Settings** → **Secrets and variables** → **Actions** → **New repository secret**

| Secret 名 | 值 |
|-----------|-----|
| `SSH_HOST` | `43.139.191.19` |
| `SSH_USER` | `ubuntu` |
| `SSH_PRIVATE_KEY` | `deploy_key` 文件**全部内容** |
| `SSH_PORT` | `22`（可选，默认 22） |
| `APP_PATH` | `/var/www/zhongqiao`（可选） |

粘贴私钥时包含首尾：

```
-----BEGIN OPENSSH PRIVATE KEY-----
...
-----END OPENSSH PRIVATE KEY-----
```

### ⑥ 推送触发

```bash
git add .
git commit -m "chore: enable github actions deploy"
git push origin main
```

打开 **Actions** 看是否成功。

---

## 流程说明

```
git push
  → GitHub Actions
  → rsync backend/ 到服务器（不覆盖 .env / 数据库 / 上传）
  → 服务器执行 deploy-remote-update.sh
       composer install
       php artisan migrate --force
       config/route/view cache
       reload php-fpm
  → 完成
```

### 不会被覆盖的文件

| 路径 | 原因 |
|------|------|
| `.env` | 生产配置 |
| `database/database.sqlite` | 业务数据 |
| `storage/app/public` | 用户上传 |
| `storage/logs` | 日志 |
| `vendor` | 服务器本地安装 |

**不会执行 seed**，正式数据不会被清空。

---

## 不经过 GitHub 的临时部署

```bash
bash deploy/push-now.sh ubuntu@43.139.191.19
```

---

## 故障排查

**Permission denied (publickey)**  
检查 Secrets 私钥、服务器 `authorized_keys`、用户是否为 `ubuntu`。

**Actions 绿了网站没变**  
强刷 Ctrl+F5；看服务器文件时间：`ls -la /var/www/zhongqiao/app/Http/Controllers`

**500**  
```bash
sudo tail -80 /var/www/zhongqiao/storage/logs/laravel.log
sudo chown -R www-data:www-data /var/www/zhongqiao/storage /var/www/zhongqiao/bootstrap/cache
```

**composer / php 权限**  
再跑一次 `server-prepare-deploy-user.sh`。

---

## 相关文件

| 文件 | 作用 |
|------|------|
| [`.github/workflows/deploy.yml`](../.github/workflows/deploy.yml) | Actions 流水线 |
| [`remote-update.sh`](./remote-update.sh) | 服务器更新 |
| [`push-now.sh`](./push-now.sh) | 本机直推 |
| [`server-prepare-deploy-user.sh`](./server-prepare-deploy-user.sh) | 服务器权限一次配置 |
