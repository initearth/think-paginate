# initearth/think-paginate

面向 ThinkPHP 8 的分页扩展，内置 **Layui** 与 **Bootstrap 6** 两套驱动。通过重新绑定 `think\Paginator`，让 `Model::paginate()` 直接输出目标 CSS 框架的分页结构，业务代码无需改动。

[在线文档](https://initearth.github.io/think-paginate/) · [GitHub](https://github.com/initearth/think-paginate) · [Packagist](https://packagist.org/packages/initearth/think-paginate)

![PHP](https://img.shields.io/badge/PHP-%3E%3D8.3-777BB4?logo=php&logoColor=white) ![ThinkPHP](https://img.shields.io/badge/ThinkPHP-%3E%3D8.1-E84D3D) ![License](https://img.shields.io/badge/license-MIT-blue)

## 特性

- **零侵入**：覆盖 `think\Paginator` 容器绑定，`paginate()` 与 `Paginator::make()` 自动生效。
- **强类型**：PHP 8.3 枚举（`DriverType`、`NavButton`）与只读配置对象（`Options`），渲染入口统一。
- **易扩展**：自定义驱动只需实现 4 个 HTML 片段方法，页码窗口、省略号、导航按钮状态由基类处理；链接格式可通过回调或重写 `formatUrl()` 自定义。
- **安全**：URL 与文本统一 HTML 转义，主题与尺寸白名单校验，页码区间合并无重复页码。

## 环境要求

| 依赖 | 版本 |
| --- | --- |
| PHP | >= 8.3 |
| ThinkPHP | >= 8.1 |
| `topthink/think-orm` | 由 ThinkPHP 自动安装 |

## 安装

```bash
composer require initearth/think-paginate
```

组件通过 `extra.think.services` 注册服务。若 `vendor/services.php` 中未包含 `Initearth\ThinkPaginate\PaginateService::class`，执行：

```bash
php think service:discover
```

> ThinkPHP 应用通常在 `post-autoload-dump` 中自动执行 `service:discover`，一般无需手动处理。

## 快速上手

控制器中照常调用 `paginate()`：

```php
namespace app\controller;

use app\model\User;
use think\facade\View;

class Index
{
    public function index()
    {
        $list = User::where('status', 1)->paginate(15);

        return View::fetch('index', ['list' => $list]);
    }
}
```

模板中用 `raw` 输出分页 HTML（默认驱动为 `layui`）：

```html
{volist name="list" id="item"}
    <div>{$item.title}</div>
{/volist}

{$list|raw}
```

运行时切换驱动或覆盖配置：

```php
$list = User::paginate([
    'type'      => 'bootstrap6',
    'list_rows' => 20,
    'size'      => 'sm',
]);
```

简洁分页只输出上一页、下一页按钮：

```php
$list = User::paginate(15, true);
```

## 配置

在应用 `config/paginate.php` 中只填写需要覆盖的键，组件会自动与包内默认配置合并（应用配置优先）：

```php
<?php
// config/paginate.php
use Initearth\ThinkPaginate\DriverType;

return [
    'type'       => DriverType::Bootstrap6,
    'show_total' => true,
    'theme'      => 'blue',
];
```

| 配置项 | 类型 | 默认值 | 说明 | 生效驱动 |
| --- | --- | --- | --- | --- |
| `type` | `string \| DriverType` | `layui` | `layui`、`bootstrap6`，或 `DriverType` 枚举、自定义驱动完整类名 | 全部 |
| `prev_text` | `string \| false \| null` | `上一页` | 上一页文本，`false` / `null` / `''` 隐藏 | 全部 |
| `next_text` | `string \| false \| null` | `下一页` | 下一页文本，`false` / `null` / `''` 隐藏 | 全部 |
| `first_text` | `string \| null` | `null` | 首页按钮文本，`null` 不显示 | 全部 |
| `last_text` | `string \| null` | `null` | 尾页按钮文本，`null` 不显示 | 全部 |
| `dots_text` | `string` | `…` | 省略号文本 | 全部 |
| `side` | `int` | `3` | 当前页左右连续页码数，小于 1 按 1 处理 | 全部 |
| `theme` | `string` | `default` | 对应 `layui-laypage-{theme}`，仅允许字母、数字、`-`、`_`，非法值回退 `default` | layui |
| `show_total` | `bool` | `false` | 输出 `<span class="layui-laypage-count">共 N 条</span>`，简洁分页自动忽略 | layui |
| `size` | `string` | `''` | `sm` 或 `lg`，非法值忽略 | bootstrap6 |
| `url_formatter` | `callable` | `null` | 自定义链接生成器，仅运行时传入 | 全部 |

> `list_rows`、`var_page` 由 ThinkPHP 的 `paginate()` 参数决定，不在此配置。

### 自定义链接格式

默认链接由 ThinkPHP 生成（如 `/list?page=4`）。需要 RESTful 路径或自定义参数时，在 `paginate()` 中传入 `url_formatter` 回调：

```php
$list = User::paginate([
    'url_formatter' => fn (int $page, $paginator) => "/articles/page/{$page}?rows=" . $paginator->listRows(),
]);
```

回调签名为 `callable(int $page, Driver $paginator): string`，渲染每个可点击链接（页码、首页、上一页、下一页、尾页）时都会调用一次，禁用状态的按钮不会调用；生成的 URL 仍会经过 HTML 转义。

两个参数的意义：

| 参数 | 类型 | 说明 |
| --- | --- | --- |
| `$page` | `int` | 该链接对应的**目标页码**，例如「上一页」传入当前页减 1、「下一页」传入当前页加 1、尾页传入 `$paginator->lastPage()` |
| `$paginator` | `Initearth\ThinkPaginate\Driver\Driver` | 当前**分页器实例**，可调用 `listRows()`（每页条数）、`currentPage()`、`lastPage()`、`total()`、`items()` 等方法，用于拼接额外参数或生成签名；不需要时可省略该形参 |

回调不可序列化，请勿写入配置文件或配置缓存。也可对分页器实例链式调用 `$list->urlFormatter(fn (int $page) => "/articles/page/{$page}")`（传 `null` 恢复默认），或在自定义驱动中重写 `formatUrl(int $page): string`。

## 输出结构

### Layui

```html
<div class="layui-box layui-laypage layui-laypage-default">
    <a href="/index/index?page=4" class="layui-laypage-prev">上一页</a>
    <a href="/index/index?page=1">1</a>
    <span class="layui-laypage-spr">…</span>
    <span class="layui-laypage-curr"><em class="layui-laypage-em"></em><em>5</em></span>
    <a href="/index/index?page=10">10</a>
    <a href="/index/index?page=6" class="layui-laypage-next">下一页</a>
    <span class="layui-laypage-count">共 100 条</span>
</div>
```

页码使用真实 `href` 链接，服务端渲染即可跳转，无需额外 JavaScript。

### Bootstrap 6

```html
<ul class="pagination">
    <li class="page-item"><a class="page-link" href="/index/index?page=4">上一页</a></li>
    <li class="page-item active" aria-current="page"><span class="page-link">5</span></li>
    <li class="page-item"><a class="page-link" href="/index/index?page=6">下一页</a></li>
</ul>
```

可在模板中用 `<nav aria-label="分页导航">` 包裹输出。

## 自定义驱动

继承 `Initearth\ThinkPaginate\Driver\Driver`，实现 4 个 HTML 片段方法：

```php
<?php

namespace app\paginator;

use Initearth\ThinkPaginate\Driver\Driver;
use Initearth\ThinkPaginate\NavButton;

final class MyDriver extends Driver
{
    protected function wrap(string $html): string
    {
        return '<nav class="my-pagination">' . $html . '</nav>';
    }

    protected function renderPageLink(string $url, string $label, ?NavButton $button = null): string
    {
        return '<a href="' . $url . '">' . $label . '</a>';
    }

    protected function renderDisabled(string $label, ?NavButton $button = null): string
    {
        return '<span class="disabled">' . $label . '</span>';
    }

    protected function renderCurrentPage(string $label): string
    {
        return '<span class="active">' . $label . '</span>';
    }
}
```

`$button` 为 `NavButton::First|Previous|Next|Last` 时表示导航按钮，为 `null` 时表示页码或省略号。基类在调用片段方法前已统一对 `$url`、`$label` 做 HTML 转义，无需重复调用 `$this->escape()`（如需转义自定义属性可继续使用）。配置 `'type' => MyDriver::class` 即可启用；配置通过只读属性 `$this->config`（`Options`）访问，`render()` 为 `final`。

## 工作原理

`PaginateService` 合并默认配置并重新绑定 `think\Paginator`；驱动解析优先级为：`paginate()` 的 `type` > `config/paginate.php` 的 `type` > 默认 `layui`。`DriverResolver` 将 `DriverType`、名称或自定义类名解析为 `class-string<Driver>`，`Driver` 基类统一计算页码区间与导航按钮状态，再委派给具体驱动输出 HTML。

## 文档与测试

完整指南、API 参考与常见问题见 [在线文档](https://initearth.github.io/think-paginate/)。

```bash
composer install
composer test
```

文档站点本地开发：

```bash
cd docs && npm install && npm run dev
```

## License

MIT
