# 功能清单

> 本文档把 BigTallPlus 主题的能力按「面向用户的功能」组织，并映射到具体页面、模板、Pattern 与 API。配套阅读：[architecture.md](./architecture.md)、[index.md](./index.md)。

---

## 1. 首页：品牌叙事 + 商品入口

| 维度 | 内容 |
| --- | --- |
| 页面 / 模板 | `templates/front-page.html` |
| 用户价值 | 一屏内传达品牌定位、当下主推商品与 CTA 转化 |
| 组成 Pattern | `hero-cover` → `cta-banner` → `weekly-feature` → `deal-of-the-day` → `featured-products` → `category-tiles` → `blog-grid` → `testimonial-slider` → `brand-strip` |
| 关键交互 | AOS 滚动入场动画、Hero CTA 跳转商品列表、品类瓦片悬停放大 |
| 后端依赖 | WooCommerce `wc_get_products()` 与 `product-collection` 区块 |

## 2. 商品详情页

| 维度 | 内容 |
| --- | --- |
| 页面 / 模板 | `templates/single-product.html` |
| 用户价值 | 让用户在一屏看到商品图、价格、评分、加购、相关推荐 |
| 组成区块 | `woocommerce/product-image-gallery`、`product-breadcrumbs`、`product-title`、`product-price`、`product-rating`、`add-to-cart-form`、`product-meta`、`related-products` |
| 自定义样式 | `sale-strikeout`（旧价删除线）、`badge-corner`（角标徽章）、`zoom-in-frame`（图片悬停放大） |
| 关键交互 | 数量步进器、加入购物车 AJAX、相关商品 4 列 grid |
| 同步逻辑 | `topselling-sync.js` 在视口宽度变化时按产品图宽度同步邻接区块宽度 |

## 3. 用户系统：登录 / 注册 / 个人中心

| 维度 | 内容 |
| --- | --- |
| 页面 | `/login`、`/register`、`/account`（由 Ultimate Member 提供） |
| 用户价值 | 提供独立站标准的注册登录流程，与 WooCommerce 账户体系打通 |
| 自动建页 | `btplus_ensure_um_auth_pages()` 检测页面是否存在，缺失则用 `wp_insert_post()` 创建并注入 `[ultimatemember form_id="..."]` 短代码 |
| 视觉适配 | `assets/css/custom-auth.css` 调整 UM 默认表单的字号、按钮、品牌色 |
| 容错 | 站点迁移、克隆环境时无需手动重建页面，激活主题即可恢复 |
| API / 钩子 | `after_switch_theme`、`init` |

## 4. 多级垂直 Mega Menu

| 维度 | 内容 |
| --- | --- |
| 页面 | 全站 Header（`parts/header.html` → `header-default` Pattern） |
| 用户价值 | 站在用户视角一眼看清品类层级，悬停即可浏览二级商品组 |
| 实现方式 | Max Mega Menu 插件 + 自定义 CSS + `mega-menu-adjust.js` + `topselling-sync.js` |
| 视觉特征 | 左列固定宽度品类列表（CSS 变量 `--mega-col-width` 控制）、右列纯色浮出面板、菜单总高度与首屏产品图对齐 |
| 抗插件回写 | `MutationObserver` 监听 `min-width` / `min-height` 注入并立即清除 |
| 移动端 | {待补充：是否提供独立的移动端汉堡菜单交互方案} |

## 5. 11 套全局风格变体

| 维度 | 内容 |
| --- | --- |
| 入口 | WordPress 后台 → 外观 → 编辑器 → 风格 → 浏览风格 |
| 用户价值 | 站长一键切换全站色板，无需改代码即可做促销季视觉 |
| 风格清单 | bright-red、bright-violet、cyan、deep-pink、golden-lime、lavender-pink、light-azure、lime-green、mango、sea-green、sky-blue |
| 实现方式 | `styles/*.json` 仅覆盖 `palette` 与少量 button / heading token，继承根 `theme.json` 的字体与 layout |
| 影响范围 | 首页、商品列表、详情页、博客、购物车、Footer 全部跟随切换 |

## 6. 系统页面（404 / 站点地图 / 购物车 / 结算 / 博客）

| 页面 | 模板 | Pattern | 用户价值 |
| --- | --- | --- | --- |
| 404 | `templates/404.html` | `404` | 用品牌语调引导用户返回首页或搜索 |
| 站点地图 | `templates/page.html` + `sitemap` Pattern | `sitemap` | 让搜索引擎与用户都能快速找到所有页面 |
| 博客列表 | `templates/home.html` / `archive.html` | `blog-grid` | 内容营销入口，叠加分类筛选 |
| 文章详情 | `templates/single.html` | — | 标准文章版式，叠加左 / 右侧栏选项 |
| 购物车 | `templates/cart.html` | — | WooCommerce 购物车区块叠加品牌按钮样式 |
| 结算 | `templates/checkout.html` | — | 多步结算流程，沿用 WooCommerce 默认逻辑 |
| 左 / 右侧栏页 | `page-left-sidebar.html`、`page-right-sidebar.html` | `parts/sidebar.html` | 给 CMS 类页面提供侧栏布局选择 |

## 7. 性能与体验细节

- **AOS 动画**：仅在首屏 / 卡片入场时触发，避免长滚动持续 reflow。
- **字体策略**：5 套自托管可变 TTF（Inter / Public Sans / Quicksand / Sora / Urbanist），规避第三方 CDN 阻塞。
- **图片**：商品图沿用 WooCommerce 默认尺寸生成；首页 Hero 为 JPG，未做 WebP/AVIF 自动协商（优化空间见 [todo.md](./todo.md)）。
- **CSS 拆分**：`grocery-and-organic-store-blocks-style.min.css`、`aos.min.css`、`custom-auth.css` 分文件加载，避免单一巨包。
- **无构建步骤**：所有 JS 都是浏览器原生 ES5/ES6，部署即生效。

---

> 待补充功能清单（实测数据、转化率、A/B 实验等）见 [todo.md](./todo.md)。
