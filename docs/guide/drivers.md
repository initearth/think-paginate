# 内置驱动

组件提供 `DriverType` 枚举定义的两种内置驱动。

| 枚举 | 名称 | 说明 |
| --- | --- | --- |
| `DriverType::Layui` | `layui` | Layui `layui-laypage` 风格（默认） |
| `DriverType::Bootstrap6` | `bootstrap6` | Bootstrap 6 `page-item` / `page-link` 风格 |

## Layui

```php
return ['type' => 'layui'];
```

输出结构：

```html
<div class="layui-box layui-laypage layui-laypage-default">
    <a href="/index/index?page=1" class="layui-laypage-first">首页</a>
    <a href="/index/index?page=4" class="layui-laypage-prev">上一页</a>
    <a href="/index/index?page=1">1</a>
    <a href="/index/index?page=2">2</a>
    <span class="layui-laypage-spr">…</span>
    <a href="/index/index?page=4">4</a>
    <span class="layui-laypage-curr"><em class="layui-laypage-em"></em><em>5</em></span>
    <a href="/index/index?page=6">6</a>
    <a href="/index/index?page=6" class="layui-laypage-next">下一页</a>
    <a href="/index/index?page=10" class="layui-laypage-last">尾页</a>
    <span class="layui-laypage-count">共 100 条</span>
</div>
```

页码使用真实 `href` 链接而非 Layui 的 `javascript:;` + `data-page`，服务端渲染即可直接跳转，无需额外 JavaScript。

可用专属配置：`theme`（如 `'blue'`）、`show_total`（`true` 时追加总条数）。

## Bootstrap 6

```php
return ['type' => 'bootstrap6'];
```

输出结构：

```html
<ul class="pagination">
    <li class="page-item"><a class="page-link" href="/index/index?page=4">上一页</a></li>
    <li class="page-item"><a class="page-link" href="/index/index?page=4">4</a></li>
    <li class="page-item active" aria-current="page"><span class="page-link">5</span></li>
    <li class="page-item"><a class="page-link" href="/index/index?page=6">6</a></li>
    <li class="page-item"><a class="page-link" href="/index/index?page=6">下一页</a></li>
</ul>
```

Bootstrap 6 推荐用 `<nav aria-label="...">` 包裹分页列表，可在模板中自行添加：

```html
<nav aria-label="分页导航">
    {$list|raw}
</nav>
```

可用专属配置：`size`（`'sm'` 或 `'lg'`，对应 `pagination-sm` / `pagination-lg`）。

## 切换驱动

修改配置后需清理 ThinkPHP 配置缓存（删除 `runtime` 目录下的缓存文件）；也可在查询时临时切换：

```php
$list = User::paginate(['type' => 'bootstrap6', 'size' => 'sm']);
```
