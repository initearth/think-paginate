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
}
```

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

`fromArray()` 使用蛇形配置键（`prev_text`、`show_total` 等），`false` / `null` 的文本配置会归一化为空字符串，`side` 最小为 1。

## `Driver`

```php
abstract class Driver extends \think\Paginator
{
    protected readonly Options $config;

    final public function render(): string;

    abstract protected function wrap(string $html): string;
    abstract protected function renderPageLink(string $url, string $label, ?NavButton $button = null): string;
    abstract protected function renderDisabled(string $label, ?NavButton $button = null): string;
    abstract protected function renderCurrentPage(string $label): string;

    protected function renderDots(): string;
    protected function escape(string $value): string;
}
```

`render()` 在 `hasPages()` 为 `false` 时返回空字符串。`escape()` 使用 `ENT_QUOTES | ENT_SUBSTITUTE` 与 `UTF-8` 编码。

## `PaginateService`

```php
final class PaginateService extends \think\Service
{
    public function register(): void;
}
```

在注册阶段将包内 `config/paginate.php` 与应用配置合并，并重新绑定 `\think\Paginator` 到驱动工厂闭包。
