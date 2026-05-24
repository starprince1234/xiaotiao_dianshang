# 技术架构

> 本文档描述 BigTallPlus WordPress 主题的整体架构、关键模块与设计取舍。配套阅读：[index.md](./index.md)、[features.md](./features.md)、[challenges.md](./challenges.md)。

---

## 1. 整体架构：区块主题 + 覆盖层

主题以 TemplateHouse「Grocery and Organic Store v1.0.4」FSE 主题为基底，在其之上构建一层 BigTallPlus 品牌化覆盖层，而非 fork 整个主题。决策动机：

- 保留区块主题的 FSE 升级路径与可视化编辑能力。
- 让品牌化改动集中在 `inc/`、`patterns/` 和 `styles/` 三个目录，便于回退或迁移。
- 在不修改插件源码的前提下，用 CSS + 少量 JS 重写 Max Mega Menu 视觉。

```
┌─────────────────────────────────────────────────────────────┐
│                  WordPress 6.x + WooCommerce                │
├─────────────────────────────────────────────────────────────┤
│  Plugins 层                                                 │
│    - Ultimate Member（认证）                                │
│    - Max Mega Menu（多级菜单核心，未改源码）                │
│    - AOS（滚动动画）                                        │
├─────────────────────────────────────────────────────────────┤
│  Block Theme 基底（TemplateHouse Grocery & Organic Store）  │
│    - 默认 patterns / templates                              │
│    - shopmighty_ 命名空间                                   │
├─────────────────────────────────────────────────────────────┤
│  BigTallPlus 覆盖层                                         │
│    - theme.json v3                                          │
│    - 22 Block Patterns（覆写 + 自有）                       │
│    - 19 Block Templates                                     │
│    - ~80+ Block Styles                                      │
│    - 11 styles/*.json 全局风格变体                          │
│    - inc/ 下的自定义钩子（btplus_ 命名空间）                │
│    - assets/css + assets/js（含 mega-menu-adjust.js）       │
└─────────────────────────────────────────────────────────────┘
```

## 2. theme.json v3 配置

`theme.json` 是 FSE 主题的中枢，本项目通过它统一了：

- **Layout 尺度**：`contentSize = 980px`、`wideSize = 1960px`，由所有区块继承。
- **色板**：除了 `palette` 外还内置 4 个语义色 token——`#233a95`（primary 主蓝）、`#F8C519`（secondary 辅黄）、`#FB392D`（terniary/warning 强调红）、`#022E1C`（heading 标题深绿）。
- **字体族**：5 套自托管可变字体（Inter / Public Sans / Quicksand / Sora / Urbanist），通过 `fontFamilies` 暴露为可选。
- **字号阶梯**：`fontSizes` 与 `spacing` 给出语义化命名供编辑器选择。
- **Block 默认值**：在 `styles.blocks` 中为 WooCommerce 与核心区块预设默认 padding、line-height 与 hover 行为。

`styles/*.json`（共 11 套）继承根 `theme.json`，仅覆盖 `palette` 与少量 `styles` 字段，让站长在 FSE「风格库」一键切换主题色板而不影响布局或字体。

## 3. Block Patterns（22 个）

`patterns/` 目录通过 `inc/core/block-patterns.php` 注册，按用途分组：

| 类别 | Pattern 文件 | 说明 |
| --- | --- | --- |
| Header / Footer | `header-default.php`、`footer-default.php` | 顶部多级菜单 + 站点标识；底部品牌信息、订阅表单、社媒链接 |
| 首页主视觉 | `home-banner-1.php`、`hero-cover.php` | Hero 区，叠加 CTA 与品牌 slogan |
| 首页运营位 | `cta-banner.php`、`deal-of-the-day.php`、`weekly-feature.php` | 限时活动 / 当日精选 |
| 商品矩阵 | `product-grid.php`、`category-tiles.php`、`featured-products.php` | 调用 WooCommerce 区块组合 |
| 内容流 | `blog-grid.php`、`testimonial-slider.php`、`brand-strip.php` | 博客列表、客户评价、品牌墙 |
| 系统页面 | `404.php`、`sitemap.php`、`coming-soon.php` | 错误页、站点地图、占位页 |
| 商品卡片 | `product-card-default.php`、`product-card-sale.php`、`product-card-compact.php` | 多个 Block Pattern 形成可复用商品卡片 |

> 实际清单合计 22 个，与 `register_block_pattern_category` 的注册顺序一致。`parts/header.html` 仅做一行 `<!-- wp:pattern slug="grocery-and-organic-store/header-default" /-->` 转发，证明覆盖层走「Pattern 替换」而非 fork。

## 4. Block Templates（19 个）

`templates/` 目录提供 19 套 FSE HTML 模板：

- **核心页**：`index.html`、`front-page.html`、`home.html`、`page.html`、`single.html`
- **WooCommerce**：`single-product.html`、`archive-product.html`、`taxonomy-product_cat.html`、`taxonomy-product_tag.html`、`product-search-results.html`、`cart.html`、`checkout.html`
- **博客与归档**：`archive.html`、`category.html`、`tag.html`、`author.html`、`search.html`
- **变体页面**：`page-left-sidebar.html`、`page-right-sidebar.html`、`404.html`

模板内通过 `wp:template-part` 引用 `parts/header.html`、`parts/footer.html`、`parts/sidebar.html`，再用 `wp:pattern` 调用 `patterns/*.php`，形成「模板 → 模板部件 → 模式 → 区块」的四层组合。

## 5. Block Styles（~80+）

`inc/core/block-style.php` 在主题加载时通过 `register_block_style()` 一次性注册 80+ 自定义样式变体，覆盖：

- `core/button`：hover-fill、ghost、underline、icon-pill 等。
- `core/image`：zoom-on-hover、grayscale-to-color、cover-fade、tilt-3d。
- `core/heading` / `core/paragraph`：strikethrough-promo、accent-bar、kicker。
- `woocommerce/product-price`：sale-strikeout、large-emphasis、currency-superscript。
- `woocommerce/product-image`：badge-corner、ratio-square、zoom-in-frame。
- `woocommerce/products-by-attribute` 与 `product-collection`：4-column-tight、card-shadow。

注册函数仅声明 `name` / `label`，对应 CSS 写在 `assets/css/blocks.css` 与 `grocery-and-organic-store-blocks-style.min.css`。这种「PHP 注册 + CSS 实现」分离让样式可以在编辑器侧栏直接选用，且能与 11 套 `styles/*.json` 共存。

## 6. 风格变体（styles/*.json，11 套）

`styles/` 目录下：

```
bright-red.json    bright-violet.json   cyan.json
deep-pink.json     golden-lime.json     lavender-pink.json
light-azure.json   lime-green.json      mango.json
sea-green.json     sky-blue.json
```

每套变体仅覆盖 `settings.color.palette` 与少量 `styles.elements.button`、`styles.blocks.core/heading`，不修改 layout、字体与 typography token。FSE 风格库会自动列出这些变体，站长一键切换即可看到首页 / 单品页 / 购物车的统一换色。

## 7. 命名空间隔离：btplus_ vs shopmighty_

- **shopmighty_**：基础主题作者预留的前缀，主要用在 `inc/admin/welcome-notice.php` 和后台引导页。BigTallPlus 不动这部分以保留升级路径。
- **btplus_**：BigTallPlus 二开命名空间，集中在 `functions.php` 末段与 `inc/` 内的扩展文件，包括：
  - `btplus_ensure_um_auth_pages()`：检测 `/login`、`/register` 是否存在，缺失时自动建页并写入 Ultimate Member 短代码。
  - `btplus_enqueue_overrides()`：按依赖顺序加载 `custom-auth.css`、`mega-menu-adjust.js`、`topselling-sync.js`。
  - `btplus_register_pattern_overrides()`：覆写基础主题里挂在 grocery 类别下的 Pattern。

这种命名约定让升级时只需把 `btplus_*` 函数从 git diff 中过滤出来即可识别二开点。

## 8. Mega Menu 覆盖层

Max Mega Menu 是基于 jQuery 时代的插件，默认样式与 FSE 主题视觉割裂。本项目走「不动插件源码、用 CSS + 少量 JS 重写视觉」路线：

- **CSS 覆盖**（`assets/css/blocks.css`）：把顶层 `.mega-menu` 容器改成左右分栏；左列固定品类列表，右列浮出二级面板；颜色对齐主蓝 `#233a95` + 辅黄 `#F8C519`。
- **JS 高度同步**（`assets/js/mega-menu-adjust.js`）：
  1. 监听 DOM ready 与窗口 resize，读取参考产品图的真实高度。
  2. 按顶层菜单项数量等分高度，逐项写入 inline `style.height`。
  3. 暴露 CSS 自定义属性 `--mega-col-width` 控制左侧固定列宽度。
  4. 用 `MutationObserver` 监听插件运行时回写的 `min-width` / `min-height`，发现就立即清除——这是关键，否则插件会把样式覆盖回默认值。
- **宽度同步**（`assets/js/topselling-sync.js`）：用 `ResizeObserver` 将「本周热卖」区块的 `.wp-block-group` 宽度绑定到产品图的渲染宽度，保证布局在响应式断点下不抖动。
- **遗留 shim**（`assets/js/btp-sync-width.js`）：5 行的 no-op IIFE，作为旧版宽度同步逻辑的占位，避免迁移期间 enqueue 出错。后续可清理。

## 9. 集成与部署

| 模块 | 集成方式 |
| --- | --- |
| **Ultimate Member** | `btplus_ensure_um_auth_pages()` 自动建页 + `custom-auth.css/js` 调整 UM 默认表单视觉 |
| **WooCommerce** | 通过 `theme.json` 与 `block-style.php` 全局接管商品卡片、价格、按钮样式；模板侧用 WooCommerce 区块组合 |
| **AOS** | `assets/js/aos.js` + `assets/css/aos.css` 全局加载，模式文件中通过 `data-aos` 属性触发 |
| **SMTP** | `smtp-config.php` 在主题根目录提供发件配置（**敏感，详见 [scan-report.md](./scan-report.md)**） |
| **部署链路** | 本地 → VS Code SFTP 扩展 → SiteGround `wp-content/themes/`；密钥与配置在 `.vscode/sftp.json` 与 `.vscode/siteground_key`（**敏感**） |
| **缓存 / CDN** | {待补充：是否启用 SiteGround SuperCacher 或 Cloudflare} |
| **数据库迁移** | {待补充：是否使用 WP Migrate DB 等工具} |

---

> 架构未覆盖的开放议题（构建管道、CI、单元测试、性能预算）见 [todo.md](./todo.md)。
