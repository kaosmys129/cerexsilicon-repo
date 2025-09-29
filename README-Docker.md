# Manufacturer WordPress主题 - Docker本地运行指南

## 快速开始

### 1. 启动WordPress环境

```bash
# 在主题根目录下运行
docker compose up -d
```

### 2. 访问地址

- **WordPress网站**: http://localhost:8080
- **WordPress管理后台**: http://localhost:8080/wp-admin
- **phpMyAdmin数据库管理**: http://localhost:8081

### 3. 默认登录信息

首次访问WordPress时，需要进行安装配置：
- 数据库名: `wordpress`
- 用户名: `wordpress`
- 密码: `wordpress_password`
- 数据库主机: `db`
- 表前缀: `wp_`

## 端口配置

### 更改WordPress访问端口

如果8080端口被占用，可以通过以下方式更改：

#### 方法1: 修改docker-compose.yml
```yaml
wordpress:
  ports:
    - "9000:80"  # 将8080改为9000或其他端口
```

#### 方法2: 修改.env文件
```bash
WORDPRESS_PORT=9000  # 修改为您想要的端口
```

然后重新启动容器：
```bash
docker compose down
docker compose up -d
```

## 常用命令

### 启动服务
```bash
docker compose up -d
```

### 停止服务
```bash
docker compose down
```

### 查看日志
```bash
# 查看所有服务日志
docker compose logs

# 查看WordPress日志
docker compose logs wordpress

# 实时查看日志
docker compose logs -f
```

### 重启服务
```bash
docker compose restart
```

### 清理数据（谨慎使用）
```bash
# 停止并删除容器和数据卷
docker compose down -v
```

## 主题安装

1. 启动WordPress环境后，访问 http://localhost:8080
2. 完成WordPress初始安装
3. 进入管理后台 (http://localhost:8080/wp-admin)
4. 转到 **外观 > 主题**
5. Manufacturer主题应该已经可用，点击激活即可

## 故障排除

### 端口冲突
如果遇到端口冲突错误，请：
1. 检查端口是否被其他应用占用
2. 修改docker-compose.yml中的端口映射
3. 重新启动容器

### 数据库连接问题
如果WordPress无法连接数据库：
1. 确保数据库容器正常运行：`docker compose ps`
2. 检查数据库配置是否正确
3. 查看容器日志：`docker compose logs db`

### 主题文件权限问题
如果遇到文件权限问题：
```bash
# 修复文件权限
sudo chown -R www-data:www-data ./
```

## 开发模式

当前配置已启用WordPress调试模式，便于开发和调试。如需关闭，请修改docker-compose.yml中的：
```yaml
environment:
  WORDPRESS_DEBUG: 0  # 改为0关闭调试
```