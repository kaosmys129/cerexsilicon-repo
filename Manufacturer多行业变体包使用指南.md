# Manufacturer 主题多行业变体包使用指南

## 📋 概述

Manufacturer 主题提供了丰富的多行业变体包，位于 `packages` 目录中。这些包包含了不同行业的演示内容、插件和配置，帮助您快速搭建专业的行业网站。

## 📦 包类型分析

### 1. 行业演示内容包 (.xml 文件)
这些包包含完整的 WordPress 导入文件，包括页面、文章、菜单、小部件等演示内容：

#### 🏭 工业制造类
- **factory.zip** - 工厂演示
- **factory2.zip** - 工厂演示 2
- **industrial.zip** - 工业演示 1
- **industrial2.zip** - 工业演示 2
- **industrial3.zip** - 工业演示 3
- **industrial4.zip** - 工业演示 4
- **industrial5.zip** - 工业演示 5
- **industrial6.zip** - 工业演示 6
- **industrial7.zip** - 工业演示 7
- **industrial8.zip** - 工业演示 8

#### 🏠 消费品制造类
- **furniture.zip** - 家具制造
- **lamps.zip** - 灯具制造
- **cosmetics.zip** - 化妆品制造
- **tableware.zip** - 餐具制造

#### 🔧 专业制造类
- **bolt.zip** - 螺栓紧固件制造
- **parts.zip** - 汽车零部件制造
- **gates.zip** - 自动门制造
- **tubes.zip** - 管道配件制造
- **windows.zip** - 门窗玻璃制造

#### 🧪 化工材料类
- **chemical.zip** - 肥皂洗涤剂化工生产
- **ceramic.zip** - 陶瓷瓷砖制造
- **stone.zip** - 石材铺装石制造
- **pharmacy.zip** - 制药

#### 📦 包装纸品类
- **packaging.zip** - 包装
- **paper.zip** - 纸包装
- **napkins.zip** - 餐巾纸生产

#### 🏗️ 建材类
- **roofs.zip** - 屋顶外墙材料制造
- **floors.zip** - 地板地面覆盖物制造

#### 🧵 纺织类
- **textile.zip** - 纺织
- **textile3.zip** - 纺织 3
- **leather.zip** - 皮革
- **sewing.zip** - 缝纫机

#### 🚴 交通工具类
- **bicycle.zip** - 自行车制造

#### 🍿 食品类
- **snacks.zip** - 零食

#### 💡 电子类
- **led.zip** - LED 灯具电源插座制造
- **dashcam.zip** - 行车记录仪
- **gimbal.zip** - 云台

### 2. 功能插件包
这些包包含 WordPress 插件，提供额外功能：

#### 🔌 核心插件
- **redux-framework.zip** - Redux Framework（主题选项框架）
- **elementor-sm-widgets.zip** - SM Widgets（Elementor 页面构建器小部件）
- **stm-gdpr-compliance.zip** - GDPR 合规插件
- **manufacturer-tables.zip** - 表格功能插件

## 🚀 使用方法

### 方法一：通过 WordPress 后台安装（推荐）

#### 1. 激活主题并获取授权
1. 确保 Manufacturer 主题已激活
2. 在 WordPress 后台进入 **外观 > 主题**
3. 找到主题激活选项，输入购买授权码

#### 2. 安装演示内容
1. 进入 **WordPress 后台 > Manufacturer > Install Demos**
2. 选择您需要的行业演示
3. 点击 **Import** 开始安装
4. 系统会自动：
   - 安装必需的插件
   - 导入演示内容
   - 配置主题选项

#### 3. 安装插件包
1. 进入 **插件 > 安装插件 > 上传插件**
2. 选择插件 zip 文件（如 `elementor-sm-widgets.zip`）
3. 点击 **现在安装**
4. 安装完成后点击 **激活插件**

### 方法二：手动安装

#### 安装演示内容包
1. 解压演示包（如 `factory.zip`）
2. 获得 `.xml` 文件（如 `factory.xml`）
3. 在 WordPress 后台进入 **工具 > 导入**
4. 选择 **WordPress** 导入器
5. 上传 `.xml` 文件
6. 按提示完成导入

#### 安装插件包
1. 解压插件包到 `/wp-content/plugins/` 目录
2. 在后台 **插件** 页面激活插件

## 🛠️ 终端命令安装方法

### 安装插件包
```bash
# 进入 WordPress 插件目录
cd ~/wordpress-manufacturer/wp-content/plugins/

# 解压插件包
unzip /path/to/packages/elementor-sm-widgets.zip
unzip /path/to/packages/redux-framework.zip
unzip /path/to/packages/stm-gdpr-compliance.zip

# 设置正确的权限
chmod -R 755 elementor-sm-widgets/
chmod -R 755 redux-framework/
chmod -R 755 stm-gdpr-compliance/
```

### 导入演示内容
```bash
# 使用 WP-CLI 导入演示内容（需要先安装 WP-CLI）
wp import /path/to/packages/factory.xml --authors=create

# 或者解压包到临时目录
mkdir -p /tmp/demo_import
unzip /path/to/packages/factory.zip -d /tmp/demo_import/
```

## 📋 推荐安装顺序

### 1. 基础设置
1. 激活 Manufacturer 主题
2. 安装 Redux Framework
3. 配置基本主题选项

### 2. 功能增强
1. 安装 Elementor SM Widgets
2. 安装 GDPR Compliance（如需要）
3. 安装其他功能插件

### 3. 演示内容
1. 选择合适的行业演示包
2. 导入演示内容
3. 根据需要调整内容

## ⚠️ 注意事项

### 安装前准备
- **备份网站**：安装演示内容会覆盖现有内容
- **检查兼容性**：确保 WordPress 版本兼容
- **服务器要求**：确保有足够的内存和执行时间

### 常见问题
1. **导入失败**：检查文件权限和服务器内存限制
2. **插件冲突**：逐个激活插件，排查冲突
3. **样式问题**：清除缓存，重新生成 CSS

### 最佳实践
- 在测试环境先试用
- 只安装需要的演示内容
- 定期更新插件和主题
- 保持备份习惯

## 🔧 故障排除

### 导入演示内容失败
```bash
# 检查 WordPress 错误日志
tail -f ~/wordpress-manufacturer/wp-content/debug.log

# 增加 PHP 内存限制（在 wp-config.php 中）
ini_set('memory_limit', '512M');
ini_set('max_execution_time', 300);
```

### 插件激活失败
```bash
# 检查插件目录权限
ls -la ~/wordpress-manufacturer/wp-content/plugins/

# 修复权限
chmod -R 755 ~/wordpress-manufacturer/wp-content/plugins/
chown -R www-data:www-data ~/wordpress-manufacturer/wp-content/plugins/
```

## 📞 技术支持

如果遇到问题，可以：
1. 查看主题文档
2. 联系 StylemixThemes 支持团队
3. 访问 ThemeForest 支持页面

---

**提示**：建议在全新的 WordPress 安装上使用演示内容，以获得最佳效果。如果在现有网站上安装，请务必先备份！