# Homebrew + PHP 运行 WordPress 详细指南

## 🎯 概述

本指南将详细介绍如何使用 Homebrew + PHP 在 macOS 上运行 WordPress 和 Manufacturer 主题，使用端口 8080。

## ✅ 系统要求检查

### 1. 检查 Homebrew 安装状态
```bash
# 检查 Homebrew 版本
brew --version

# 如果未安装，执行以下命令安装
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
```

### 2. 检查 PHP 安装状态
```bash
# 检查 PHP 版本
php --version

# 如果未安装，使用 Homebrew 安装
brew install php
```

### 3. 检查 MySQL 安装状态
```bash
# 检查 MySQL 版本
mysql --version

# 检查 MySQL 服务状态
brew services list | grep mysql

# 如果未安装，使用 Homebrew 安装
brew install mysql

# 启动 MySQL 服务
brew services start mysql
```

## 🚀 完整安装和配置流程

### 第一步：环境准备

```bash
# 1. 确保所有服务正在运行
brew services start mysql

# 2. 创建项目目录
mkdir -p ~/wordpress-manufacturer
cd ~/wordpress-manufacturer
```

### 第二步：数据库配置

```bash
# 1. 创建 WordPress 数据库
mysql -u root -e "CREATE DATABASE IF NOT EXISTS wordpress_manufacturer CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 2. 创建数据库用户并授权
mysql -u root -e "CREATE USER IF NOT EXISTS 'wp_user'@'localhost' IDENTIFIED BY 'wp_password'; GRANT ALL PRIVILEGES ON wordpress_manufacturer.* TO 'wp_user'@'localhost'; FLUSH PRIVILEGES;"

# 3. 验证数据库创建成功
mysql -u wp_user -pwp_password -e "SHOW DATABASES;"
```

### 第三步：下载和配置 WordPress

```bash
# 1. 下载最新版 WordPress
curl -O https://wordpress.org/latest.tar.gz

# 2. 解压文件
tar -xzf latest.tar.gz

# 3. 移动文件到当前目录
mv wordpress/* . && rmdir wordpress && rm latest.tar.gz

# 4. 复制配置文件
cp wp-config-sample.php wp-config.php

# 5. 配置数据库连接信息
sed -i '' "s/database_name_here/wordpress_manufacturer/g" wp-config.php
sed -i '' "s/username_here/wp_user/g" wp-config.php
sed -i '' "s/password_here/wp_password/g" wp-config.php
```

### 第四步：安装 Manufacturer 主题

```bash
# 复制主题到 WordPress themes 目录
cp -r "/Users/peterpc/Downloads/Manufacturer 1.3.13中文【先解压本文件】/1-主题安装包/manufacturer" wp-content/themes/

# 验证主题安装
ls -la wp-content/themes/
```

### 第五步：启动 PHP 服务器

```bash
# 启动 PHP 内置服务器（端口 8080）
php -S localhost:8080

# 服务器启动成功后会显示：
# [日期时间] PHP 8.4.12 Development Server (http://localhost:8080) started
```

## 🌐 访问和配置

### 1. 访问 WordPress 安装页面
打开浏览器访问：`http://localhost:8080`

### 2. WordPress 安装向导
1. 选择语言：中文（简体）
2. 填写站点信息：
   - 站点标题：您的站点名称
   - 用户名：admin（或自定义）
   - 密码：设置强密码
   - 电子邮件：您的邮箱

### 3. 激活 Manufacturer 主题
1. 登录 WordPress 后台：`http://localhost:8080/wp-admin`
2. 进入 外观 → 主题
3. 找到并激活 "Manufacturer" 主题

## 🔧 端口配置

### 更改端口（如需要）
```bash
# 停止当前服务器（Ctrl+C）
# 使用不同端口启动
php -S localhost:9000  # 使用 9000 端口
php -S localhost:8888  # 使用 8888 端口
```

### 绑定到所有网络接口
```bash
# 允许局域网访问
php -S 0.0.0.0:8080
```

## 📋 常用终端命令

### 服务管理
```bash
# 启动 MySQL 服务
brew services start mysql

# 停止 MySQL 服务
brew services stop mysql

# 重启 MySQL 服务
brew services restart mysql

# 查看所有 Homebrew 服务状态
brew services list
```

### 数据库操作
```bash
# 连接到 MySQL
mysql -u root

# 连接到 WordPress 数据库
mysql -u wp_user -pwp_password wordpress_manufacturer

# 备份数据库
mysqldump -u wp_user -pwp_password wordpress_manufacturer > backup.sql

# 恢复数据库
mysql -u wp_user -pwp_password wordpress_manufacturer < backup.sql
```

### PHP 服务器管理
```bash
# 启动服务器（前台运行）
php -S localhost:8080

# 启动服务器（后台运行）
nohup php -S localhost:8080 > server.log 2>&1 &

# 查看 PHP 进程
ps aux | grep php

# 停止 PHP 服务器进程
pkill -f "php -S"
```

## 🛠️ 故障排除

### 常见问题及解决方案

#### 1. MySQL 连接失败
```bash
# 检查 MySQL 服务状态
brew services list | grep mysql

# 重启 MySQL 服务
brew services restart mysql

# 检查 MySQL 错误日志
tail -f /opt/homebrew/var/mysql/$(hostname).err
```

#### 2. PHP 扩展缺失
```bash
# 检查已安装的 PHP 扩展
php -m

# 安装常用扩展
brew install php@8.4-mysql
brew install php@8.4-gd
brew install php@8.4-curl
```

#### 3. 权限问题
```bash
# 修复 WordPress 文件权限
chmod -R 755 ~/wordpress-manufacturer
chmod -R 644 ~/wordpress-manufacturer/wp-config.php
```

#### 4. 端口被占用
```bash
# 查看端口占用情况
lsof -i :8080

# 杀死占用端口的进程
kill -9 <PID>
```

#### 5. 主题不显示
```bash
# 检查主题目录权限
ls -la wp-content/themes/manufacturer/

# 确保主题文件完整
ls wp-content/themes/manufacturer/style.css
```

## 🔄 日常使用流程

### 启动开发环境
```bash
# 1. 启动 MySQL 服务
brew services start mysql

# 2. 进入项目目录
cd ~/wordpress-manufacturer

# 3. 启动 PHP 服务器
php -S localhost:8080

# 4. 打开浏览器访问
open http://localhost:8080
```

### 停止开发环境
```bash
# 1. 停止 PHP 服务器（在终端按 Ctrl+C）
# 2. 可选：停止 MySQL 服务
brew services stop mysql
```

## 📊 性能优化

### PHP 配置优化
```bash
# 查看 PHP 配置文件位置
php --ini

# 编辑 php.ini 文件（如果需要）
# 常用优化设置：
# memory_limit = 256M
# max_execution_time = 300
# upload_max_filesize = 64M
# post_max_size = 64M
```

### MySQL 配置优化
```bash
# 查看 MySQL 配置
mysql -u root -e "SHOW VARIABLES LIKE '%max_connections%';"

# 优化查询缓存
mysql -u root -e "SHOW VARIABLES LIKE '%query_cache%';"
```

## 🔐 安全建议

1. **更改默认密码**：不要使用示例中的 `wp_password`
2. **限制访问**：仅在开发时使用，不要暴露到公网
3. **定期备份**：定期备份数据库和文件
4. **更新软件**：保持 PHP、MySQL 和 WordPress 更新

## 📝 总结

使用 Homebrew + PHP 运行 WordPress 的优势：
- ✅ 轻量级，资源占用少
- ✅ 配置简单，启动快速
- ✅ 完全控制开发环境
- ✅ 易于调试和开发

现在您可以在 `http://localhost:8080` 访问您的 WordPress 站点，并使用 Manufacturer 主题进行开发！