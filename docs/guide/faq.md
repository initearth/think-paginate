# 常见问题

## 分页仍然是旧版 Bootstrap 样式

1. 确认已执行 `php think service:discover`，且 `vendor/services.php` 中存在 `Initearth\ThinkPaginate\PaginateService`。
2. 确认已清除 ThinkPHP 配置缓存（删除 `runtime` 目录下的缓存文件）。
3. 确认应用的 `config/paginate.php` 没有把 `type` 写成 TP 官方驱动的完整类名。

## 修改配置后没有变化

驱动从当前请求的 `config('paginate')` 读取配置，修改配置文件后需要清理配置缓存；如果使用了 `paginate()` 参数配置，查询参数优先级最高。

## 简洁分页缺少页码和总数

这是 ThinkPHP 简洁分页的设计：不统计总数，因此无法生成页码、尾页与总条数。

## 分页链接参数丢失

ThinkPHP 会自动携带当前请求参数。如需追加额外参数，使用 `appends()` 或 `paginate(['query' => [...]])`：

```php
$list = User::paginate(['query' => ['keyword' => $keyword]]);
```

## 驱动名称写错会怎样

`DriverResolver` 只接受 `layui`、`bootstrap6` 或继承 `Driver` 的完整类名；其他名称（包括 `bootstrap`、`bs`、`bs6` 等旧别名）会抛出 `InvalidArgumentException`，错误信息中列出当前可用值。
