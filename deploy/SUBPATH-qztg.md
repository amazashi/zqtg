# 子路径部署：http://43.139.191.19/qztg

站点访问地址改为子目录 `/qztg`，而不是域名根路径。

## 1. Laravel 配置

编辑服务器上的 `/var/www/zhongqiao/.env`：

```env
APP_URL=http://43.139.191.19/qztg
SESSION_PATH=/qztg
APP_ENV=production
APP_DEBUG=false
```

然后：

```bash
cd /var/www/zhongqiao
sudo -u www-data php artisan config:clear
sudo -u www-data php artisan cache:clear
sudo -u www-data php artisan route:clear
sudo -u www-data php artisan view:clear
sudo -u www-data php artisan config:cache
sudo -u www-data php artisan route:cache
sudo -u www-data php artisan view:cache
```

## 2. Nginx

使用项目里的 `deploy/nginx-qztg.conf`：

```bash
sudo cp /var/www/zhongqiao/../deploy/nginx-qztg.conf /etc/nginx/sites-available/zhongqiao
# 如果 deploy 目录不在服务器上，直接 nano 粘贴配置
sudo ln -sf /etc/nginx/sites-available/zhongqiao /etc/nginx/sites-enabled/zhongqiao
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t
sudo systemctl reload nginx
```

## 3. 代码需包含的改动（本地已改好，重新上传）

- `APP_URL` 带 `/qztg` 时，`route()` / `asset()` 自动带前缀
- Banner / 快捷入口等库里存的 `/channel/xxx` 会经 `app_path_url()` 转成 `/qztg/channel/xxx`
- Session cookie path 设为 `/qztg`

上传新代码后：

```bash
cd /var/www/zhongqiao
sudo -u www-data composer dump-autoload -o
sudo -u www-data php artisan config:cache
sudo systemctl reload php8.1-fpm
```

## 4. 验证

- 前台：http://43.139.191.19/qztg/
- 后台：http://43.139.191.19/qztg/admin
- 静态图：http://43.139.191.19/qztg/static/images/top.jpg

## 5. 注意

- 库里的 `link` 字段继续写 `/channel/xxx` 即可，不要写死 `/qztg`
- 根路径 `/` 会 302 到 `/qztg/`
- 若以后换域名，只改 `APP_URL` 和 Nginx `server_name`
