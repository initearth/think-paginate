# API 参考

## `DriverResolver`

```php
final class DriverResolver
{
    public static function resolve(string|DriverType|null $type = null): string;
}
```

返回 `class-string<Driver>`。传入 `null` 或空字符串时返回 `Layui::class`；传入 `DriverType` 或大小写不敏感的 `layui` / `bootstrap6` 时返回对应内置驱动；传入类名时通过反射验证其为非抽象 `Driver` 子类。其余情况抛出 `InvalidArgumentException`。

## `DriverType`

```php
enum DriverType: string
{
    case Layui = 'layui';
    case Bootstrap6 = 'bootstrap6';

    public function driverClass(): string;
}
```

## `NavButton`

```php
enum NavButton: string
{
    case First = 'first';
    case Previous = 'prev';
    case Next = 'next';
    case Last = 'last';

    public function label(Options $options): string;
    public function isDisabled(\think\Paginator $paginator): bool;
    public function targetPage(\think\Paginator $paginator): int;
}
```

导航按钮的文本、禁用状态与目标页码均由枚举自身提供。

## `Options`

```php
final readonly class Options
{
    public function __construct(
        public string $prevText = '上一页',
        public string $nextText = '下一页',
        public string $firstText = '',
        public string $lastText = '',
        public string $dotsText = '…',
        public int $side = 3,
        public string $theme = 'default',
        public bool $showTotal = false,
        public string $size = '',
    ) {}

    public static function fromArray(array $options): self;
}
```

`fromArray()` 使用蛇形配置键，一次性完成配置归一化：`false` / `null` 的文本转为空字符串，`side` 最小为 1，`theme` 仅允许 `[a-zA-Z0-9_-]+`（非法值回退 `default`），`size` 仅保留 `sm` / `lg`；`url_formatter` 回调由 `Driver` 单独持有，不属于配置对象。

## `Driver`

```php
abstract class Driver extends \think\Paginator
{
    protected readonly Options $config;

    final public function render(): string;
    public function urlFormatter(?callable $formatter = null): static;
    public function getUrlRange(int $start, int $end): array;

    protected function formatUrl(int $page): string;
    protected function renderDots(): string;
    protected function escape(string $value): string;

    abstract protected function wrap(string $html): string;
    abstract protected function renderPageLink(string $url, string $label, ?NavButton $button = null): string;
    abstract protected function renderDisabled(string $label, ?NavButton $button = null): string;
    abstract protected function renderCurrentPage(string $label): string;
}
```

`render()` 在 `hasPages()` 为 `false` 时返回空字符串。基类统一使用 `escape()`（`ENT_QUOTES | ENT_SUBSTITUTE`，`UTF-8`）转义后，才将 `$url`、`$label` 传入三个 `render*` 片段方法；`escape()` 仍可供驱动转义自定义属性。

`formatUrl()` 默认调用 `parent::url($page)`；设置 `url_formatter` 或调用 `urlFormatter()` 后会改用回调，子类也可直接重写 `formatUrl()`。`getUrlRange()` 同样遵循该格式。

## `PaginateService`

```php
final class PaginateService extends \think\Service
{
    public function register(): void;
}
```

在注册阶段将包内 `config/paginate.php` 与应用配置合并，并重新绑定 `\think\Paginator` 到驱动工厂闭包。
