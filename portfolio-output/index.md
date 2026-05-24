---
title: BigTallPlus WordPress 主题
slug: bigtallplus-wordpress-theme
type: WordPress 区块主题（Block Theme / Full Site Editing）
status: 已上线
role: 全栈/主题工程师（独立开发）
liveUrl: https://bigtallplus.com/
githubUrl: "{待补充}"
cover: "{待补充}"
createdAt: "{待补充}"
updatedAt: "{待补充}"
techStack:
  - WordPress 6.x
  - WooCommerce
  - PHP 7.0+
  - theme.json v3 / Full Site Editing
  - Block Patterns / Block Templates / Block Styles
  - Ultimate Member
  - Max Mega Menu（CSS 覆盖层）
  - AOS（Animate On Scroll）
  - SiteGround + VS Code SFTP
---

# BigTallPlus WordPress 主题

> 一套面向 BigTallPlus 电商品牌定制的 WordPress 区块主题（Block Theme），在 TemplateHouse「Grocery and Organic Store v1.0.4」基础上进行完整的品牌化改造、用户系统集成与导航系统重构。已通过 SFTP 部署至 [https://bigtallplus.com/](https://bigtallplus.com/)。

---

## 1. 项目概览

BigTallPlus 是一家电商品牌的独立站，前台基于 WordPress + WooCommerce 实现。本主题是该站点的核心呈现层：在保留 FSE（Full Site Editing）可视化编辑能力的前提下，提供品牌化的视觉语言、登录注册流程、多级垂直 Mega Menu，以及 11 套可一键切换的全局风格。

- **形态**：WordPress Block Theme（FSE 主题），通过 `theme.json v3` + Block Templates + Block Patterns + Block Styles 组织 UI。
- **品牌主色**：`#233a95`（主蓝）/ `#F8C519`（辅黄）/ `#FB392D`（强调红）/ `#022E1C`（标题深绿）。
- **布局尺度**：内容区 980px，宽容器 1960px。
- **部署形态**：通过 VS Code SFTP 扩展直推 SiteGround 主机的 `wp-content/themes/` 目录。

## 2. 背景与目标

基础主题 Grocery and Organic Store 是面向有机食品的零售模板，与 BigTallPlus 的品牌定位（{待补充：实际目标用户与销售品类}）并不一致。直接套用模板会让站点缺乏品牌识别度；而完全推倒重写区块主题成本过高。因此本项目采取「在区块主题之上做覆盖层」的策略：

- 保留基础主题的升级路径与区块编辑器体验。
- 通过 `inc/` 目录下的扩展、`patterns/` 与 `templates/` 的覆盖文件、以及 `styles/*.json` 的全局风格变体，完成品牌化。
- 在不改 `wp-content/plugins` 源码的前提下，用 CSS + 少量 JS 重构 Max Mega Menu 的视觉层级。

## 3. 用户与定位

- **目标用户群**：{待补充：根据品牌名 "BigTallPlus" 推测面向高大体型 / 加大码人群，需作者确认}。
- **核心销售品类**：{待补充：基础主题文案为有机食品，与品牌名不一致，已在扫描报告中标注}。
- **价格定位**：{待补充}。

## 4. 技术栈

| 维度 | 技术 |
| --- | --- |
| 平台 | WordPress 6.x + WooCommerce |
| 主题架构 | Full Site Editing（FSE）、`theme.json` v3、Block Patterns、Block Templates、Block Styles |
| 后端语言 | PHP 7.0+ |
| 前端 | 浏览器原生 JavaScript（无构建步骤）、HTML、CSS |
| 字体 | Inter / Public Sans / Quicksand / Sora / Urbanist（全部为可变字体，自托管 TTF） |
| 用户系统 | Ultimate Member（注册 / 登录 / 个人中心） |
| 导航 | Max Mega Menu + 自定义 CSS 覆盖层 + `mega-menu-adjust.js` 动态高度同步 |
| 动效 | AOS（Animate On Scroll） |
| 部署 | SiteGround 主机 + VS Code SFTP 扩展 |
| 邮件 | SMTP（具体插件名称{待补充}） |

## 5. 架构亮点

- **22 个 Block Patterns**：覆盖 header、footer、首页 9 大区块（hero、banner、deal、product grid、testimonial、blog…）、404、sitemap、商品卡片等。
- **19 个 Block Templates**：包括首页、商品归档、单个商品详情、博客、购物车、结算、404、左/右侧栏页面模板等。
- **~80+ 自定义 Block Styles**：通过 `inc/core/block-style.php` 一次性注册，覆盖 WooCommerce 商品卡片、价格、徽章、按钮 hover、图片 hover-zoom、断折删除线等。
- **11 套全局风格变体**：`styles/bright-red.json`、`bright-violet.json`、`cyan.json`、`deep-pink.json`、`golden-lime.json`、`lavender-pink.json`、`light-azure.json`、`lime-green.json`、`mango.json`、`sea-green.json`、`sky-blue.json`，均按品牌主辅色调校。
- **btplus_ 命名空间扩展**：在 `functions.php` 中以 `btplus_` 前缀实现自定义钩子，包含登录注册页面的自动建页与短代码注入（`btplus_ensure_um_auth_pages`），与基础主题的 `shopmighty_` 命名空间彼此隔离，便于后续升级回退。
- **Mega Menu 视觉重写**：`assets/js/mega-menu-adjust.js` 在运行时读取页面参考图高度，按顶层菜单项数量精确等分高度并写入 inline style，配合 CSS 实现「与产品图等高的纯色多级垂直浮出菜单」，无需改动插件源码。

## 6. 核心功能

> 详细功能与页面映射见 [features.md](./features.md)。

- **首页**：9 个 Block Pattern 编排出 hero cover、CTA banner、本周精选、商品矩阵、博客流、品类入口、客户证言。
- **商品详情页**：基于 WooCommerce 区块（gallery、breadcrumbs、price、rating、add-to-cart、related-products），叠加自定义价格删除线、销售徽章、4 列相关商品 grid。
- **登录 / 注册**：通过 `btplus_ensure_um_auth_pages` 自动检测并建立 `/login` 与 `/register` 页面，注入 Ultimate Member 短代码，杜绝手动建页遗漏。
- **垂直 Mega Menu**：左侧固定宽度品类导航，右侧浮出二级面板；菜单总高度与商品参考图同步。
- **404 / 站点地图 / 博客 / 购物车 / 结算**：均提供独立 Block Template。
- **多色板切换**：站长可在 FSE 风格库中一键切换 11 套全局风格。

## 7. 设计与视觉

- **色彩**：以 `#233a95` 主蓝为认知锚点，搭配 `#F8C519` 辅黄作为 CTA / 徽章高亮。
- **字体策略**：标题与正文使用不同变量字族，通过 `theme.json` 的 `fontFamilies` 与 `fontSizes` 统一控制层级。
- **动效**：AOS 处理首屏、CTA、商品卡片入场；Mega Menu 进入后用纯 CSS transform 弹出二级面板。
- **图片**：assets/images/ 下保留基础主题占位素材，BigTallPlus 实拍素材{待补充：截图素材}。

## 8. 性能与可访问性

- **资源加载**：CSS / JS 拆分为 `grocery-and-organic-store-blocks-style.min.css`、`aos.min.css`、`custom-auth.css` 等多个独立文件，按需加载。
- **字体**：自托管 TTF 而非 Google Fonts CDN，规避第三方阻塞。
- **图片**：商品图片走 WooCommerce 默认尺寸生成；hero / cover 图为 JPG。
- **可访问性**：模式文件普遍使用 `esc_html_e()` / `esc_attr_e()` 提供 i18n 与转义；具体的 WCAG 符合度{待补充：需通过 axe / Lighthouse 实测}。

## 9. 部署与运维

- **主机**：SiteGround（推断自 `.vscode/siteground_key`，具体套餐{待补充}）。
- **发布流程**：本地 → VS Code SFTP 扩展 → SiteGround `wp-content/themes/`。
- **凭据管理**：`smtp-config.php`、`.vscode/sftp.json`、`.vscode/siteground_key` 包含敏感信息，必须加入 `.gitignore` 并轮换。详情见 [scan-report.md](./scan-report.md)。
- **CDN / 缓存**：{待补充：是否启用 SiteGround SuperCacher、Cloudflare}。

## 10. 挑战与思考

> 完整复盘见 [challenges.md](./challenges.md)。

- 如何在不 fork 整个区块主题的前提下完成深度品牌化？
- 如何让 Max Mega Menu（一个 jQuery 时代的插件）在 FSE 主题里保持视觉一致？
- 如何处理基础主题里硬编码的英文占位文案（包括杂货品牌信息、电话、地址）？
- 如何让登录 / 注册页面在迁移环境后仍能自动恢复？

## 11. 上线效果

- 站点已部署：[https://bigtallplus.com/](https://bigtallplus.com/)
- 上线时间 / 累计访问 / 转化率：{待补充}

## 12. 致谢与许可

- 基础主题：Grocery and Organic Store v1.0.4 by TemplateHouse，GPL v2 or later。
- 二次开发层 LICENSE：{待补充}。
- 字体：Inter / Public Sans / Quicksand / Sora / Urbanist，均为 SIL Open Font License 1.1。
- 插件：Ultimate Member、Max Mega Menu、AOS。

---

> 本页面由项目扫描自动生成草案，作者已对待补充事项进行人工标注。截图、demo 视频、真实运营数据见 [todo.md](./todo.md)。
