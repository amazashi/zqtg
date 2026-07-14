# 江苏省常州高级中学官网 CMS（Laravel 单体）

复刻原站 [http://www.scz.czedu.cn/](http://www.scz.czedu.cn/) 的学校门户 + 内容管理后台。

技术栈：**Laravel 10 + Blade + SQLite（可切 MySQL）**，前台响应式，后台同域 `/admin`。

## 功能

### 前台门户
- 首页：轮播 Banner、焦点图文、学校新闻/通知公告 Tab、快捷入口、校园风光滚动、友情链接
- 栏目：概览页 / 文章列表 / 单页 / 外链
- 文章详情：富文本、附件、上一篇/下一篇、点击量
- 全站搜索
- 响应式：桌面 1200px 还原 + 平板/手机适配

### 管理后台 `/admin`
- 登录鉴权
- 栏目树 CRUD（类型、导航、排序）
- 文章 CRUD（置顶、外链、焦点、状态）
- 首页运营（轮播顶图 / 焦点 / 校园风光 / 快捷入口，支持上传）
- 友情链接（5 组 + 图片链）
- **站点配置（可换校）**：学校中英文名、校训、Logo、顶栏背景、内页横幅、主题色、地址电话备案等

## 环境要求

- PHP >= 8.1（本机可用 Laragon：`D:\software\laragon\bin\php\php-8.1.10-Win32-vs16-x64`）
- Composer
- 扩展：`pdo_sqlite`（或 `pdo_mysql`）、`mbstring`、`openssl`、`fileinfo`、`gd`

## 快速启动

```bash
# 进入项目
cd backend

# 若尚未安装依赖
composer install

# 配置环境（首次）
copy .env.example .env          # Windows
# cp .env.example .env          # Git Bash

# 确保 .env 中：
# DB_CONNECTION=sqlite
# DB_DATABASE=绝对路径/database/database.sqlite

# 生成密钥 & 初始化库
php artisan key:generate
type nul > database\database.sqlite   # Windows 创建空库文件
php artisan migrate --seed
php artisan storage:link

# 启动
php artisan serve
```

浏览器访问：

| 地址 | 说明 |
|------|------|
| http://127.0.0.1:8000 | 前台首页 |
| http://127.0.0.1:8000/admin | 后台 |
| 账号 `admin` / 密码 `admin123` | 默认管理员 |

### 使用 Laragon PHP（Git Bash 示例）

```bash
export PATH="/d/software/laragon/bin/php/php-8.1.10-Win32-vs16-x64:/d/software/laragon/bin/composer:$PATH"
cd /e/parttime-job/czedu/backend
php artisan serve
```

### 切换 MySQL

`.env`：

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=czedu
DB_USERNAME=root
DB_PASSWORD=
```

然后：

```bash
php artisan migrate:fresh --seed
```

## 目录结构

```
backend/
├── app/
│   ├── Http/Controllers/     # 前台 + Admin 控制器
│   ├── Models/               # Channel / Article / Banner / FriendLink / SiteConfig
│   └── Providers/
├── database/
│   ├── migrations/           # CMS 表结构
│   ├── seeders/              # 演示数据（栏目树、新闻、Banner…）
│   └── database.sqlite
├── public/
│   ├── css/style.css         # 响应式样式（原站配色）
│   ├── js/app.js             # 轮播 / Tab / 移动菜单
│   └── static/images/        # 从原站抓取的静态图
├── resources/views/
│   ├── layouts/              # 前台 / 后台布局
│   ├── home/ channel/ article/
│   └── admin/                # 后台页面
└── routes/web.php
```

## 路由一览

```
GET  /                         首页
GET  /channel/{slug}           栏目
GET  /article/{id}             文章
GET  /search?keyword=          搜索
GET  /admin/login              后台登录
GET  /admin                    工作台
CRUD /admin/channels|articles
GET  /admin/banners|links|config
```

## 数据模型要点

| 表 | 说明 |
|----|------|
| `channels` | 无限级栏目树，`type`：1概览 2列表 3单页 4外链 |
| `articles` | 文章；`external_url` 支持微信外链；`is_top/is_slide` |
| `banners` | 首页素材，`position`：home_banner / home_focus / campus_photo / shortcut |
| `friend_links` | 友链分组 central/city/resource/school/other/image |
| `site_configs` | KV 站点配置 |
| `users` | 后台用户，`role`=admin/editor |

## 演示数据说明

种子数据已按原站结构写入：
- 主导航 9 项 + 学校新闻/通知公告
- 走进常中等子栏目
- 9 条学校新闻 + 8 条通知公告
- 首页轮播/焦点/校园风光（图片暂用原站 OSS，可后台替换为本地）

## 后续可扩展

1. 富文本编辑器（WangEditor / TinyMCE）接入文章表单
2. 图片上传控件（已有 `/admin/upload/image` 接口）
3. 栏目级权限、操作日志
4. 原站内容批量爬取入库（注意授权）
5. 信息公开子系统、英文站

## 声明

本项目为学习/演示用途的视觉与功能复刻。正式对外使用需获得学校授权，并替换备案、主办、统计等主体信息。演示图片来自原站 OSS，生产环境请迁移到自有存储。
