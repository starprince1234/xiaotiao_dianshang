MEGA Menu 修改说明

概述
- 识别：站点使用 Max Mega Menu（或相似 Mega Menu 插件），HTML 类名例如 `mega-menu-item`、`mega-sub-menu`、`mega-menu-description`。
- 目标：将 Mega Menu 调整为简洁的多级飞出（白底、深色文字、悬停浅灰、隐藏描述、右箭头指示、移动端回退为堆叠）。

已实施更改
1. 在主题样式表中追加了覆盖样式：
   - 文件：wp-content/themes/grocery-and-organic-store/style.css
   - 位置：文件末尾，新增 "Custom Mega Menu Overrides" 样式块（隐藏 `mega-menu-description`、设置白底/悬停/阴影/多级飞出、箭头指示、移动端回退）。
2. 未直接修改插件文件或菜单生成的 HTML；本方案通过 CSS 隐藏描述并控制显示与定位，保持插件 JS 行为不变。

快速回退
- 若需回滚：从主题样式表 `style.css` 中移除新增的 "Custom Mega Menu Overrides" 部分，或替换为原始备份。

如何进一步定制
- 更换箭头符号：在 `style.css` 中修改 `.mega-indicator::after` 的 `content` 属性（示例使用 `\276F`）。
- 更改宽度/间距：调整 `min-width` 与 `padding` 值。
- 如果插件样式优先级高，可在选择器末尾加 `!important` 或将 CSS 放入子主题并确保在插件样式之后加载。

将样式拆分为单独文件（可选）
- 推荐（更干净、易回退）：将新增 CSS 保存为 `css/mega-menu-custom.css`，并通过子主题 `functions.php` 挂载：

```php
add_action('wp_enqueue_scripts', function(){
  wp_enqueue_style('site-mega-menu-custom', get_stylesheet_directory_uri().'/css/mega-menu-custom.css', [], '1.0');
});
```

测试建议
- 在桌面端逐级悬停验证：一级子菜单从父项下方展开，含子项的条目悬停后二级向右飞出。 
- 在移动端（≤800px）检查菜单是否按插件移动菜单行为显示（本 CSS 将回退为垂直堆叠）。

已完成的工单记录
- 将覆盖样式追加至 `style.css`（主题目录）。

如需我：
- A) 将 CSS 移到单独文件并自动 enqueue（会创建 `css/mega-menu-custom.css` 并修改 `functions.php`），
- B) 在模板中直接移除 `mega-menu-description` 节点（需要明确修改哪些模板/位置），
- C) 提交更改到仓库并生成 commit 信息，
请回复 A、B 或 C。