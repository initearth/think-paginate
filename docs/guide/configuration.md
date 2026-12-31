# 配置说明

组件自带默认配置文件 `config/paginate.php`，安装后即可使用。如需自定义，在应用 `config` 目录新建 `config/paginate.php`，**只写需要覆盖的键**，服务注册时会自动与默认配置合并，应用配置优先。

```php
<?php
// config/paginate.php
return [
    'type'       => 'layui',
    'prev_text'  => '上一页',
    'next_text'  => '下一页',
    'first_text' => '首页',
    'last_text'  => '尾页',
    'dots_text'  => '…',
    'side'       => 3,
    'theme'      => 'default',
    'show_total' => true,
    'size'       => '',
];
```

## 配置项

| 配置项 | 类型 | 默认值 | 说明 | 生效驱动 |
| --- | --- | --- | --- | --- |
| `type` | `string \| DriverType` | `layui` | 驱动名称 `layui`、`bootstrap6`，或 `DriverType` 枚举、自定义驱动完整类名 | 全部 |
| `prev_text` | `string \| false \| null` | `上一页` | 上一页按钮文本，`false` / `null` / `''` 时隐藏 | 全部 |
| `next_text` | `string \| false \| null` | `下一页` | 下一页按钮文本，`false` / `null` / `''` 时隐藏 | 全部 |
| `first_text` | `string \| null` | `null` | 首页按钮文本，`null` 时不显示 | 全部 |
| `last_text` | `string \| null` | `null` | 尾页按钮文本，`null` 时不显示 | 全部 |
| `dots_text` | `string` | `…` | 页码省略号文本 | 全部 |
| `side` | `int` | `3` | 当前页左右各显示的连续页码数，小于 1 时按 1 处理 | 全部 |
| `theme` | `string` | `default` | Layui 主题，对应 `layui-laypage-{theme}`，仅允许字母、数字、`-`、`_`；非法值回退 `default` | layui |
| `show_total` | `bool` | `false` | 是否输出 `<span class="layui-laypage-count">共 N 条</span>`，简洁分页自动忽略 | layui |
| `size` | `string` | `''` | 分页尺寸，可用 `sm`、`lg`，非法值忽略 | bootstrap6 |
| `url_formatter` | `callable` | `null` | 自定义链接生成器，仅运行时传入（见下方「自定义链接格式」） | 全部 |

::: info
每页条数 `list_rows`、分页变量 `var_page` 由 ThinkPHP 的 `paginate()` 方法参数决定，不放在本组件配置中。例如 `paginate(20)` 表示每页 20 条。
:::

## 运行时覆盖

`paginate()` 的第一个参数支持传入数组，优先级高于 `config/paginate.php`：

```php
$list = User::paginate([
    'type'       => 'layui',
    'show_total' => true,
    'theme'      => 'blue',
]);
```

```php
$list = User::paginate([
    'type' => \app\paginator\MyDriver::class,
]);
```

配置值也可直接使用 `DriverType` 枚举，获得 IDE 自动补全：

```php
use Initearth\ThinkPaginate\DriverType;

return [
    'type' => DriverType::Bootstrap6,
];
```

## 自定义链接格式

默认链接由 ThinkPHP 的 `Paginator::url()` 生成（如 `/list?page=4`）。需要 RESTful 路径、自定义查询参数或额外签名时，可在 `paginate()` 中传入 `url_formatter` 回调：

```php
$list = User::paginate([
    'url_formatter' => fn (int $page, $paginator) => "/articles/page/{$page}?rows=" . $paginator->listRows(),
]);
```

回调签名为 `callable(int $page, Driver $paginator): string`，第二个参数为当前分页器实例（可省略）。生成的 URL 仍会经过 HTML 转义。由于回调无法序列化，**不要写入 `config/paginate.php` 配置文件或配置缓存**，请在查询时传入。

拿到分页器实例后，也可以链式设置或恢复默认格式：

```php
$list->urlFormatter(fn (int $page) => "/articles/page/{$page}");
$list->urlFormatter(null); // 恢复 ThinkPHP 默认链接
```

自定义驱动还可以直接重写 `protected function formatUrl(int $page): string`，详见[自定义驱动](/guide/custom-driver)。

## 页码窗口

页码由「首尾固定页码」和「当前页滑动窗口」合并计算，并对重叠或相邻的区间自动合并，保证任意 `side` 值下都不会出现重复页码；无法合并的跳跃区间以 `dots_text` 连接。

例如 `side = 3`、共 100 页、当前第 50 页时输出：`1 2 … 47 48 49 50 51 52 53 … 99 100`。

所有文本与 URL 均通过 `htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')` 转义。
