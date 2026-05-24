# Xiaotiao Dianshang WordPress Theme

Xiaotiao Dianshang 是一个基于 TemplateHouse「Grocery and Organic Store」二次整理的 WordPress 区块主题，面向 WooCommerce 电商站点使用。项目包含完整站点编辑模板、WooCommerce 商品/购物车/结账模板、区块样板、颜色风格变体，以及登录注册和 Mega Menu 的本地定制。

线上站点：https://bigtallplus.com/

## 目录

- [线上站点](#线上站点)
- [功能特性](#功能特性)
- [技术栈](#技术栈)
- [项目结构](#项目结构)
- [环境要求](#环境要求)
- [快速开始](#快速开始)
- [环境变量](#环境变量)
- [常用命令](#常用命令)
- [测试](#测试)
- [构建](#构建)
- [部署](#部署)
- [API 文档](#api-文档)
- [数据库说明](#数据库说明)
- [复现检查清单](#复现检查清单)
- [常见问题](#常见问题)
- [贡献指南](#贡献指南)
- [License](#license)

## 线上站点

当前主题对应的线上站点为：https://bigtallplus.com/

## 功能特性

- WordPress Full Site Editing 区块主题结构，包含 `theme.json`、`templates/`、`parts/` 和 `patterns/`。
- WooCommerce 页面模板：商品归档、单品页、购物车、结账页和商品区块样板。
- 多套样式变体，位于 `styles/`，可在站点编辑器中切换色板。
- Ultimate Member 登录/注册页面辅助逻辑，会自动创建登录与注册页面并处理登录跳转。
- Max Mega Menu 相关 CSS/JS 调整，用于多级菜单、飞出菜单和移动端回退。
- 可选本地 SMTP 覆盖配置，适合搭配 Mailpit 等本地邮件调试工具。

## 技术栈

- CMS：WordPress
- 主题：Block Theme / Full Site Editing
- 电商：WooCommerce
- 用户系统：Ultimate Member（根据代码推断，需在 WordPress 插件中安装启用）
- 菜单：Max Mega Menu 或兼容 HTML 结构的 Mega Menu 插件
- 邮件调试：WP Mail SMTP 或兼容 `wp_mail_smtp_custom_options` 过滤器的 SMTP 插件，可选搭配 Mailpit
- 语言：PHP、HTML、CSS、JavaScript、JSON
- 部署：当前本地存在 SiteGround + SFTP 配置痕迹，真实凭据不应提交

## 项目结构

```text
.
├── assets/                 # 主题图片、字体、CSS、JS
├── inc/                    # 主题初始化、后台欢迎页、区块样式注册
├── parts/                  # FSE 模板部件：页头、页脚、侧边栏
├── patterns/               # WordPress 区块样板和 WooCommerce 样板
├── styles/                 # theme.json 样式变体
├── templates/              # FSE 页面模板
├── .env.example            # 本地开发和部署变量示例，不含真实值
├── .gitignore              # Git 忽略规则
├── functions.php           # 主题功能入口
├── MEGA-MENU-README.md     # Mega Menu 定制说明
├── readme.txt              # WordPress 主题说明与资源版权信息
├── screenshot.png          # WordPress 主题截图
├── smtp-config.example.php # SMTP 私有配置模板
├── style.css               # 主题样式与 WordPress 主题头信息
└── theme.json              # 全局样式、字体、色板和布局配置
```

不应提交的本地文件包括 `.vscode/`、真实 `smtp-config.php`、`.env`、数据库 dump、日志、缓存、压缩包和本地生成的 `portfolio-output/`。

## 环境要求

- WordPress >= 5.9，主题元信息显示已测试到 WordPress 6.8。
- PHP >= 7.0，建议使用当前受支持的 PHP 8.x 版本。
- WooCommerce，建议安装当前稳定版本。
- Ultimate Member，登录/注册流程需要。
- Max Mega Menu 或兼容菜单插件，Mega Menu 定制需要。
- 可选：WP Mail SMTP 与 Mailpit，用于本地邮件调试。

本仓库是 WordPress 主题目录，不包含完整 WordPress 核心、插件、数据库或 Docker 运行栈。

## 快速开始

1. 克隆仓库。

```bash
git clone https://github.com/starprince1234/xiaotiao_dianshang.git
cd xiaotiao_dianshang
```

2. 准备 WordPress 环境。

可以使用本地已有 WordPress、Local、DDEV、DevKinsta、XAMPP、Docker WordPress 栈或远程测试站点。请先安装并能访问 WordPress 后台。

3. 安装主题。

方式 A：将仓库目录放入 WordPress 主题目录。

```bash
# 示例路径，请按你的 WordPress 安装目录调整
cp -R . /path/to/wordpress/wp-content/themes/grocery-and-organic-store
```

方式 B：在 WordPress 后台上传主题压缩包。

```bash
# 在仓库父目录执行，或使用系统压缩工具
zip -r grocery-and-organic-store.zip xiaotiao_dianshang -x "*/.git/*" "*/.vscode/*" "*/portfolio-output/*"
```

然后进入 WordPress 后台：外观 > 主题 > 添加新主题 > 上传主题。

4. 配置环境变量或私有配置。

```bash
cp .env.example .env
```

`.env` 主要供本地 WordPress/Docker/SFTP 工具或私有 SMTP 配置参考。本主题本身不会自动读取 `.env`。

如果需要本地邮件调试：

```bash
cp smtp-config.example.php smtp-config.php
```

然后按你的 Mailpit 或 SMTP 服务修改环境变量。真实 `smtp-config.php` 不应提交。

5. 安装并启用必要插件。

- WooCommerce：商品、购物车、结账和商品区块需要。
- Ultimate Member：登录/注册页面逻辑需要。
- Max Mega Menu：Mega Menu 定制需要。
- WP Mail SMTP：只有使用 `smtp-config.php` 时需要。

6. 启用主题。

进入 WordPress 后台：外观 > 主题 > Grocery and Organic Store > 启用。

7. 打开站点。

```text
http://localhost:你的端口
```

具体地址取决于你的本地 WordPress 环境，例如 `http://localhost:8080`。

## 环境变量

| 变量名 | 必填 | 默认值 | 说明 |
| ------ | ---- | ------ | ---- |
| WORDPRESS_ENV | 否 | development | 本地 WordPress 环境标识，供外部工具使用 |
| WORDPRESS_URL | 否 | http://localhost:8080 | 本地站点地址，供文档和工具参考 |
| WORDPRESS_DB_HOST | 否 | localhost | 本地 WordPress 数据库主机，供完整本地栈使用 |
| WORDPRESS_DB_NAME | 否 | wordpress | 本地 WordPress 数据库名 |
| WORDPRESS_DB_USER | 否 | wordpress | 本地 WordPress 数据库用户 |
| WORDPRESS_DB_PASSWORD | 否 | change_me | 本地 WordPress 数据库密码；生产值应放部署平台环境变量或 GitHub Secrets |
| SMTP_HOST | 否 | localhost | SMTP 主机；真实生产值应放部署平台环境变量或 GitHub Secrets |
| SMTP_PORT | 否 | 1025 | SMTP 端口 |
| SMTP_AUTH | 否 | false | 是否启用 SMTP 认证 |
| SMTP_USERNAME | 否 | 空 | SMTP 用户名；真实值应放部署平台环境变量或 GitHub Secrets |
| SMTP_PASSWORD | 否 | 空 | SMTP 密码；真实值应放部署平台环境变量或 GitHub Secrets |
| SMTP_SECURE | 否 | 空 | SMTP 加密方式，例如 `tls` 或 `ssl` |
| SMTP_FROM_EMAIL | 否 | admin@example.com | 发件邮箱 |
| SMTP_FROM_NAME | 否 | Xiaotiao Dianshang | 发件人名称 |
| SFTP_HOST | 否 | example.com | 部署主机；真实值建议放 GitHub Secrets 或本地私有配置 |
| SFTP_PORT | 否 | 22 | SFTP 端口 |
| SFTP_USERNAME | 否 | your_sftp_username | SFTP 用户名；真实值建议放 GitHub Secrets 或本地私有配置 |
| SFTP_PRIVATE_KEY | 否 | your_private_key_here | SFTP 私钥；真实值必须放 GitHub Secrets 或本地私有配置 |
| SFTP_PASSPHRASE | 否 | your_private_key_passphrase_here | SFTP 私钥口令；真实值必须放 GitHub Secrets 或本地私有配置 |
| SFTP_REMOTE_PATH | 否 | /path/to/wp-content/themes/grocery-and-organic-store | 远程主题目录 |

当前仓库未配置 GitHub Actions。如果未来增加自动部署，建议将 `SFTP_HOST`、`SFTP_PORT`、`SFTP_USERNAME`、`SFTP_PRIVATE_KEY`、`SFTP_PASSPHRASE`、`SMTP_USERNAME`、`SMTP_PASSWORD` 等放入 GitHub Secrets。

## 常用命令

当前主题没有 `package.json`、`composer.json`、`Makefile` 或自动化脚本，因此没有仓库内置的安装、构建、测试命令。

常用 WordPress 操作：

```bash
# 复制 SMTP 配置模板，仅本地需要时执行
cp smtp-config.example.php smtp-config.php

# 复制环境变量模板
cp .env.example .env
```

如果你的 WordPress 环境安装了 WP-CLI，可以使用类似命令启用主题：

```bash
wp theme activate grocery-and-organic-store
```

## 测试

当前项目暂未配置自动化测试。

建议每次修改后在 WordPress 环境中检查：

- 主题能正常启用，前台无 PHP fatal error。
- 首页、归档页、搜索页、单篇文章页、商品归档、单品页、购物车、结账页可打开。
- WooCommerce 商品区块能渲染真实商品。
- Ultimate Member 登录和注册页面能创建并跳转正常。
- Mega Menu 桌面端多级菜单和移动端菜单行为正常。
- 浏览器控制台无关键 JavaScript 错误。

## 构建

当前项目没有构建流程，源码文件即 WordPress 主题文件。

如需打包上传 WordPress 后台，可在仓库父目录压缩主题目录，并排除 `.git/`、`.vscode/`、`.env`、`portfolio-output/`、日志、数据库和私有配置。

## 部署

当前线上站点：https://bigtallplus.com/

当前项目暂未提供固定部署流程。部署时请先配置 WordPress 环境和必要插件，再将主题目录上传到：

```text
wp-content/themes/grocery-and-organic-store
```

部署前确认：

- 不上传 `.env`、`.vscode/`、私钥、真实 `smtp-config.php`、数据库 dump、日志和缓存。
- 生产 SMTP、SFTP、数据库等敏感值放在主机控制台、部署平台环境变量或 GitHub Secrets 中。
- WordPress 后台已安装并启用 WooCommerce、Ultimate Member 和需要的菜单/SMTP 插件。

如果未来配置 GitHub Actions 自动部署，请先创建 GitHub Secrets，并在 PR 中审查部署脚本不会打印密钥。

## Docker 运行方式

当前项目没有 Dockerfile 或 `docker-compose.yml`。如果需要完全可复现的一键本地 WordPress 环境，可以后续补充 Docker Compose，把 WordPress、MySQL 和 Mailpit 一起编排。

## API 文档

本项目是 WordPress 主题，不是独立后端 API 服务，因此没有独立 API 文档。

## 数据库说明

本仓库不包含数据库、迁移或种子数据。

数据库由 WordPress 和 WooCommerce 管理。克隆仓库后需要准备一个可用的 WordPress 数据库，并在 WordPress 安装流程或 `wp-config.php` 中配置连接信息。

不要提交真实数据库文件或 dump，例如 `*.sql`、`*.db`、`*.sqlite`、`*.dump`。

## 复现检查清单

- [ ] 已安装 WordPress、PHP 和数据库环境。
- [ ] 已将本仓库放入 `wp-content/themes/grocery-and-organic-store`。
- [ ] 已安装并启用 WooCommerce。
- [ ] 已安装并启用 Ultimate Member。
- [ ] 如需 Mega Menu，已安装并配置 Max Mega Menu 或兼容插件。
- [ ] 如需本地邮件调试，已复制 `smtp-config.example.php` 为 `smtp-config.php` 并配置环境变量。
- [ ] 已确认 `.env`、私钥、SFTP 配置和数据库 dump 没有提交。
- [ ] 已在 WordPress 后台启用主题。
- [ ] 已打开首页、商品页、购物车、结账页、登录页和注册页检查。

## 常见问题

### 启用主题后页面缺少商品内容怎么办？

请确认 WooCommerce 已安装启用，并且站点中已有商品数据。商品区块会根据 WordPress / WooCommerce 当前数据动态渲染。

### 登录或注册页面不正常怎么办？

请确认 Ultimate Member 已安装启用，并检查后台是否存在登录、注册表单。主题代码会尝试创建登录和注册页面，但表单插件仍需可用。

### Mega Menu 样式没有生效怎么办？

请确认站点菜单插件输出了 `mega-menu-item`、`mega-sub-menu`、`mega-menu-description` 等兼容类名。更多说明见 `MEGA-MENU-README.md`。

### 本地邮件没有收到怎么办？

如果使用 Mailpit，请确认 Mailpit 正在监听 `localhost:1025`。如果使用其他 SMTP 服务，请复制 `smtp-config.example.php` 为私有 `smtp-config.php`，并通过环境变量配置主机、端口、用户名和密码。

### 公开到 GitHub 前最需要检查什么？

确认 `.vscode/`、`.env`、真实 `smtp-config.php`、SSH 私钥、SFTP 配置、数据库 dump、日志和压缩包都没有进入提交范围。当前 `.gitignore` 已覆盖这些类型。

## 贡献指南

这是个人项目，暂未开放完整贡献流程。如需协作，请先提交 issue 或联系维护者。提交前请确保不包含真实密钥、账号密码、私钥、数据库 dump 或本地部署配置。

## License

原主题 `Grocery and Organic Store` 声明使用 GNU General Public License v2 or later。资源版权和字体/图片来源见 `readme.txt`。

当前仓库暂未提供独立 `LICENSE` 文件。公开发布前建议确认是否添加 GPL v2 or later 的 `LICENSE` 文件。
