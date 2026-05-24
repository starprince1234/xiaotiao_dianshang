# 挑战与思考

> 本文档复盘 BigTallPlus 主题在开发与上线过程中遇到的关键问题、当时的决策权衡与最终方案。配套阅读：[architecture.md](./architecture.md)、[scan-report.md](./scan-report.md)。

---

## 1. 在不 fork 整个区块主题的前提下完成深度品牌化

**问题**：基础主题「Grocery and Organic Store」是面向有机食品零售的模板，与 BigTallPlus 的品牌定位完全不一致；但 fork 整个 FSE 主题意味着失去基础主题的升级路径。

**思考**：

- 直接 fork：自由度最高，但每次基础主题升级都要手工合并 → 长期维护成本高。
- 子主题（child theme）：标准做法，但子主题继承的 `theme.json` 合并规则在 v3 下仍有边界 case，且无法干净覆盖 Pattern。
- 覆盖层（override layer）：在原主题上叠加 `inc/` 扩展、覆写 `patterns/` 与 `templates/`、用 `styles/*.json` 重定义色板。

**最终选择**：覆盖层路线。把所有二开点收敛到 `btplus_` 命名空间，让 `git diff` 一眼能看出修改范围；基础主题的 `shopmighty_` 后台引导逻辑保持不动。

**代价**：基础主题里硬编码的英文占位文案（杂货品牌信息、电话、地址）需要逐个 Pattern 复写覆盖，且部分 Pattern 文件的英文 slug（如 `grocery-and-organic-store/header-default`）仍保留——见 [scan-report.md](./scan-report.md)。

## 2. 让 Max Mega Menu 在 FSE 主题里保持视觉一致

**问题**：Max Mega Menu 是基于 jQuery 时代的插件，默认样式与 FSE 主题视觉割裂；插件运行时还会回写 `min-width` / `min-height` 等内联样式，覆盖主题 CSS。

**思考**：

- 改插件源码：升级即丢失，不可取。
- 完全替换为自研菜单：开发量大、要重做无障碍与多级支持。
- CSS 覆盖 + JS 监听：保留插件能力，只接管视觉层。

**最终方案**：

1. CSS 重写 `.mega-menu` 容器为左右分栏布局，左列固定品类、右列浮出面板。
2. `mega-menu-adjust.js` 在 DOM ready 与 resize 时读取参考产品图高度，按顶层菜单项数量等分高度并写 inline style。
3. 用 `MutationObserver` 监听插件回写的 `min-width` / `min-height`，发现就立即清除。
4. 暴露 CSS 变量 `--mega-col-width` 控制左列宽度，方便不同断点微调。

**收获**：把对插件的依赖收敛到「读 DOM + 写样式」一层，不绑死插件版本。

## 3. 让登录 / 注册页面在迁移环境后仍能自动恢复

**问题**：Ultimate Member 的登录 / 注册页面靠站长手工建页 + 短代码插入。每次迁移到新环境（staging、克隆站、灾备）都可能遗漏。

**最终方案**：`btplus_ensure_um_auth_pages()`

- 在 `after_switch_theme` 与 `init` 钩子里检测 `/login`、`/register` slug 是否存在。
- 缺失则用 `wp_insert_post()` 创建页面，写入 `[ultimatemember form_id="..."]` 短代码。
- 表单 ID 通过 `get_option()` 读取，便于后期换不同的 UM 表单。

**好处**：激活主题即恢复，新环境上手成本接近零。

## 4. 在多色板切换中保持布局与字体稳定

**问题**：早期把 `font-family`、`spacing`、`button-padding` 一并写进每套 `styles/*.json`，导致切换风格时字体跳变、按钮高度抖动。

**最终方案**：

- 根 `theme.json` 集中管理 layout、字体族、字号阶梯、间距阶梯。
- `styles/*.json` 只负责 `settings.color.palette` 与极少量 `styles.elements.button.color`、`styles.blocks.core/heading`。
- 切换风格不会触发 reflow，只触发 paint。

## 5. 宽度同步逻辑的迭代：btp-sync-width → topselling-sync

**问题**：早期版本的「本周热卖」区块宽度与产品图宽度对不齐，尤其是图片懒加载完成后会出现一次 reflow。

**演进**：

1. 第一版 `btp-sync-width.js`：监听 window resize，手工读 `getBoundingClientRect()` 后写宽度。问题——懒加载图片完成后没事件可绑。
2. 第二版 `topselling-sync.js`：用 `ResizeObserver` 直接观察图片元素，加上 `MutationObserver` 监听图片 `src` 替换，覆盖懒加载场景。
3. `btp-sync-width.js` 退化为 5 行 no-op IIFE，作为 enqueue 兼容 shim，等下个版本可以直接删除。

**收获**：先用兼容 API（getBoundingClientRect + resize）验证想法，再迁移到现代 Observer API，把状态收敛到一个文件。

## 6. 凭据管理：本地敏感文件不能跟随部署

**问题**：项目根目录有 `smtp-config.php`、`.vscode/sftp.json`、`.vscode/siteground_key`，全部含敏感凭据。

**当前策略**：

- 物理上仅存在于开发机，不入仓（{待补充：是否已写入 `.gitignore`}）。
- SFTP 部署时通过路径过滤排除 `.vscode/` 与 `smtp-config.php`（{待补充：实际过滤规则需在 `.vscode/sftp.json` 的 `ignore` 字段中确认}）。

**风险与建议**：详见 [scan-report.md](./scan-report.md) 的「敏感信息」章节。建议轮换 SMTP 密码与 SSH key，将 SMTP 配置迁到 SiteGround 环境变量或 WP 后台插件管理。

## 7. 从「杂货模板」中找回品牌身份

**问题**：基础主题 Pattern 文件大量硬编码英文占位文案（如 "Fresh Organic Vegetables"、"Daily Deals"、电话与地址）。直接套用会让站点像杂货店而不是 BigTallPlus。

**最终做法**：

- 列出所有受影响 Pattern（22 个里的多数）。
- 用 `esc_html_e()` / `esc_attr_e()` 包装文案，方便后续接入 i18n。
- 文案逐个替换为 BigTallPlus 主题文案（{待补充：实际文案是否已 100% 替换需要扫描确认；扫描脚本中识别到 `header-default.php` 仍含 grocery 模板默认文案，已记入 [scan-report.md](./scan-report.md)}）。

---

> 当前仍未解决的开放问题（性能预算、单元测试、CI/CD）见 [todo.md](./todo.md)。
