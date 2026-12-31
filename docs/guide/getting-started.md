# 快速开始

## 环境要求

| 依赖 | 版本 |
| --- | --- |
| PHP | >= 8.3 |
| ThinkPHP | >= 8.1 |
| topthink/think-orm | 由 ThinkPHP 自动安装 |

## 安装

```bash
composer require initearth/think-paginate
```

组件通过 Composer 的 `extra.think.services` 暴露服务。安装完成后检查项目根目录的 `vendor/services.php` 是否包含：

```php
Initearth\ThinkPaginate\PaginateService::class
```

如果不存在，执行一次：

```bash
php think service:discover
```

::: tip
ThinkPHP 应用通常会在 `composer.json` 的 `post-autoload-dump` 中自动执行 `service:discover`，安装依赖后一般无需手动处理。
:::

## 基本使用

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

模板中直接输出分页 HTML（必须使用 `raw` 避免被转义）：

```html
{volist name="list" id="item"}
    <div>{$item.title}</div>
{/volist}

{$list|raw}
```

默认驱动为 `layui`。切换到 Bootstrap 6 只需修改 `config/paginate.php` 中的 `type`，或在查询时临时指定：

```php
$list = User::paginate([
    'type'      => 'bootstrap6',
    'list_rows' => 20,
]);
```

## 简洁分页

```php
$list = User::paginate(15, true);
```

简洁模式只输出上一页、下一页按钮，不统计总数，因此没有页码、尾页和总条数。

## 运行测试

```bash
composer install
composer test
```
