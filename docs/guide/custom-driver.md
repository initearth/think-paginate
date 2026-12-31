# 自定义驱动

自定义驱动继承 `Initearth\ThinkPaginate\Driver\Driver`。基类已封装页码窗口、省略号、导航按钮状态、配置解析与 HTML 转义，子类只需实现 4 个 HTML 片段方法。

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

基类在调用片段方法前已统一对 `$url`、`$label` 做 HTML 转义，无需重复调用 `$this->escape()`（需要转义自定义属性时仍可使用）。配置 `'type' => MyDriver::class` 即可使用。

## 方法说明

| 方法 | 用途 |
| --- | --- |
| `wrap(string $html): string` | 包裹全部分页内容，例如输出 `<div>` 或 `<ul>`，可追加总条数等附注 |
| `renderPageLink(string $url, string $label, ?NavButton $button = null): string` | 渲染可点击链接；`$button` 非空时表示导航按钮，为空时表示页码链接 |
| `renderDisabled(string $label, ?NavButton $button = null): string` | 渲染禁用状态（不可点击的导航按钮或省略号） |
| `renderCurrentPage(string $label): string` | 渲染当前页码 |

`NavButton` 枚举包含 `First`、`Previous`、`Next`、`Last` 四个值，其 `value` 分别是 `first`、`prev`、`next`、`last`，可直接用于拼接 CSS 类名。

## 读取配置

驱动实例上持有只读配置对象 `protected readonly Options $config`，例如：

```php
protected function wrap(string $html): string
{
    return '<nav data-side="' . $this->config->side . '">' . $html . '</nav>';
}
```

`render()` 被声明为 `final`，统一处理「单页不渲染」、简洁模式、区间计算与最终包装；子类只需关注标记输出。

## 自定义链接生成

默认通过 `formatUrl(int $page): string` 调用 ThinkPHP 的 `Paginator::url()`。子类可直接重写该方法，或在运行时通过 `url_formatter` 配置 / `urlFormatter()` 方法注入回调，三种方式都作用于页码链接、导航按钮与 `getUrlRange()`：

```php
protected function formatUrl(int $page): string
{
    return "/articles/page/{$page}";
}
```

生成的 URL 由基类统一转义后传入片段方法。
