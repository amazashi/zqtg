# 服务器部署指南（Ubuntu 22.04 + Nginx + PHP + SQLite/MySQL）

适用：Ubuntu 22.04 云服务器。  
站点路径：`/var/www/zhongqiao`  
子路径访问：`http://你的IP/qztg/`（见 [SUBPATH-qztg.md](./SUBPATH-qztg.md)）

**想自动更新、不用每次手动上传？** → 看 **[CICD.md](./CICD.md)**（GitHub Actions）。

---

## 0. 你需要准备的信息

| 项目 | 示例 |
|------|------|
| 服务器公网 IP | 如 `43.139.191.19` |
| SSH 账号 | `ubuntu` |
| 域名（可选） | 如 `www.xxx.com`，没有就用 IP + `/qztg` |
| 本机项目路径 | `e:\parttime-job\czedu\backend` |

安全组/防火墙放行：**22（SSH）**、**80（HTTP）**、**443（HTTPS，有域名再开）**

---

## 推荐工作流

| 场景 | 做法 |
|------|------|
| 第一次上线 | 本文手动部署一次 |
| 以后改代码 | [CICD.md](./CICD.md) 推 Git 自动部署 |
| 临时热修 | `bash deploy/push-now.sh ubuntu@IP` |

---

## 1. 登录服务器

本机 PowerShell / Git Bash：

```bash
ssh ubuntu@你的公网IP
```

---

## 2. 一键安装运行环境

把仓库里的脚本拷上去，或直接在服务器粘贴执行：

```bash
# 更新系统
sudo apt update && sudo apt -y upgrade

# Nginx + PHP 8.1 + 扩展 + Composer 依赖工具
sudo apt -y install nginx php8.1-fpm php8.1-cli php8.1-common \
  php8.1-mbstring php8.1-xml php8.1-curl php8.1-zip php8.1-gd \
  php8.1-sqlite3 php8.1-mysql php8.1-bcmath unzip curl git sqlite3

# 安装 Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
composer -V
```

验证：

```bash
php -v
nginx -v
php-fpm8.1 -v
```

---

## 3. 上传代码

### 方式 A：本机打包上传（最简单）

**本机 Git Bash：**

```bash
cd /e/parttime-job/czedu
# 不打包 vendor，服务器上再 composer install（更稳）
tar --exclude='backend/vendor' --exclude='backend/node_modules' \
    --exclude='backend/storage/logs/*' --exclude='backend/.env' \
    -czf zhongqiao-backend.tar.gz backend

scp zhongqiao-backend.tar.gz ubuntu@你的公网IP:~/
```

**服务器：**

```bash
sudo mkdir -p /var/www
sudo tar -xzf ~/zhongqiao-backend.tar.gz -C /var/www
# 解压后应有 /var/www/backend
sudo mv /var/www/backend /var/www/zhongqiao
sudo chown -R www-data:www-data /var/www/zhongqiao
```

### 方式 B：Git 拉取（有仓库时）

```bash
sudo mkdir -p /var/www
sudo git clone 你的仓库地址 /var/www/zhongqiao
# 若仓库根目录含 backend 子目录，则：
# sudo ln -s /var/www/repo/backend /var/www/zhongqiao
```

---

## 4. 配置 Laravel

```bash
cd /var/www/zhongqiao

# 安装 PHP 依赖
sudo -u www-data composer install --no-dev --optimize-autoloader

# 环境文件
sudo -u www-data cp .env.example .env
sudo -u www-data php artisan key:generate
```

编辑环境变量：

```bash
sudo nano /var/www/zhongqiao/.env
```

### 方案 1：SQLite（推荐先跑通，零配置）

```env
APP_NAME="上海中侨同高"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://你的公网IP

DB_CONNECTION=sqlite
# 下面这行填绝对路径
DB_DATABASE=/var/www/zhongqiao/database/database.sqlite

SESSION_DRIVER=file
CACHE_STORE=file
FILESYSTEM_DISK=public
LOG_CHANNEL=stack
LOG_LEVEL=error
```

创建数据库文件：

```bash
sudo -u www-data touch /var/www/zhongqiao/database/database.sqlite
```

### 方案 2：MySQL（正式一点）

```bash
sudo apt -y install mysql-server
sudo mysql -e "CREATE DATABASE zhongqiao CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
sudo mysql -e "CREATE USER 'zq'@'localhost' IDENTIFIED BY '改成强密码';"
sudo mysql -e "GRANT ALL ON zhongqiao.* TO 'zq'@'localhost'; FLUSH PRIVILEGES;"
```

`.env`：

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=zhongqiao
DB_USERNAME=zq
DB_PASSWORD=改成强密码
```

### 迁移 + 演示数据

```bash
cd /var/www/zhongqiao
sudo -u www-data php artisan migrate --force
sudo -u www-data php artisan db:seed --class=ZhongqiaoSeeder --force
sudo -u www-data php artisan storage:link
sudo -u www-data php artisan config:cache
sudo -u www-data php artisan route:cache
sudo -u www-data php artisan view:cache
```

目录权限：

```bash
sudo chown -R www-data:www-data /var/www/zhongqiao
sudo find /var/www/zhongqiao/storage /var/www/zhongqiao/bootstrap/cache -type d -exec chmod 775 {} \;
sudo find /var/www/zhongqiao/storage /var/www/zhongqiao/bootstrap/cache -type f -exec chmod 664 {} \;
```

---

## 5. 配置 Nginx

```bash
sudo nano /etc/nginx/sites-available/zhongqiao
```

粘贴（IP 访问示例）：

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name _;   # 有域名改成 www.xxx.com

    root /var/www/zhongqiao/public;
    index index.php;

    client_max_body_size 32M;

    # 安全：隐藏敏感文件
    location ~ /\.(?!well-known).* {
        deny all;
    }

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|webp|woff2?)$ {
        expires 7d;
        access_log off;
        try_files $uri =404;
    }
}
```

启用站点：

```bash
sudo ln -sf /etc/nginx/sites-available/zhongqiao /etc/nginx/sites-enabled/zhongqiao
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t
sudo systemctl reload nginx
sudo systemctl enable nginx php8.1-fpm
```

---

## 6. 防火墙

```bash
sudo ufw allow OpenSSH
sudo ufw allow 'Nginx Full'
sudo ufw --force enable
sudo ufw status
```

云厂商控制台安全组也要放行 80/443。

---

## 7. 访问

浏览器打开：

- 前台：`http://你的公网IP/`
- 后台：`http://你的公网IP/admin`
- 账号：`admin` / `admin123`（上线后立刻改密码）

---

## 8. 绑定域名 + HTTPS（可选）

1. 域名解析 A 记录 → 公网 IP  
2. Nginx `server_name` 改成域名  
3. 装证书：

```bash
sudo apt -y install certbot python3-certbot-nginx
sudo certbot --nginx -d www.你的域名.com -d 你的域名.com
```

`.env` 里 `APP_URL=https://www.你的域名.com`，然后：

```bash
cd /var/www/zhongqiao
sudo -u www-data php artisan config:cache
```

---

## 9. 以后更新代码

本机重新打包上传后，服务器执行：

```bash
cd /var/www/zhongqiao
# 若用 git: sudo -u www-data git pull
sudo -u www-data composer install --no-dev --optimize-autoloader
sudo -u www-data php artisan migrate --force
sudo -u www-data php artisan config:cache
sudo -u www-data php artisan route:cache
sudo -u www-data php artisan view:cache
sudo systemctl reload php8.1-fpm
```

**注意：** `db:seed` 会清空业务数据重灌演示数据，正式环境不要随便 seed。

---

## 10. 常见问题

### 502 Bad Gateway
```bash
sudo systemctl status php8.1-fpm
sudo tail -50 /var/log/nginx/error.log
```

### 500 / 白屏
```bash
sudo tail -80 /var/www/zhongqiao/storage/logs/laravel.log
# 确认 .env 里 APP_KEY 有值、DB 路径正确、权限是 www-data
```

### 图片 404
```bash
sudo -u www-data php artisan storage:link
ls -la /var/www/zhongqiao/public/static
```

### 权限报错
```bash
sudo chown -R www-data:www-data /var/www/zhongqiao/storage /var/www/zhongqiao/bootstrap/cache
```

---

## 11. 上线检查清单

- [ ] `APP_DEBUG=false`
- [ ] `APP_ENV=production`
- [ ] 已改管理员密码
- [ ] 安全组只开必要端口
- [ ] 有域名则上 HTTPS
- [ ] 定期备份 `database.sqlite` 或 MySQL + `storage/app`

备份 SQLite 示例：

```bash
sudo cp /var/www/zhongqiao/database/database.sqlite /root/backup-zq-$(date +%F).sqlite
```
