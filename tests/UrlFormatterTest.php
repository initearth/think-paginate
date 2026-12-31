<?php

declare(strict_types=1);

namespace Initearth\ThinkPaginate\Tests;

use Initearth\ThinkPaginate\Driver\Bootstrap6;
use Initearth\ThinkPaginate\Driver\Driver;
use Initearth\ThinkPaginate\Driver\Layui;
use Initearth\ThinkPaginate\Tests\Fixtures\FormatUrlDriver;
use PHPUnit\Framework\TestCase;

class UrlFormatterTest extends TestCase
{
    public function testOptionCallbackCustomizesPageAndNavigationUrls(): void
    {
        $html = $this->layui([
            'url_formatter' => static fn (int $page): string => "/articles/page/{$page}",
        ])->render();

        $this->assertStringContainsString('href="/articles/page/4" class="layui-laypage-prev"', $html);
        $this->assertStringContainsString('href="/articles/page/6" class="layui-laypage-next"', $html);
        $this->assertStringContainsString('href="/articles/page/1">1</a>', $html);
        $this->assertStringNotContainsString('?page=', $html);
    }

    public function testOptionCallbackWorksWithBootstrap6(): void
    {
        $html = $this->bootstrap6([
            'url_formatter' => static fn (int $page): string => "/list/p{$page}",
        ])->render();

        $this->assertStringContainsString('href="/list/p4">上一页</a>', $html);
        $this->assertStringContainsString('href="/list/p6">下一页</a>', $html);
    }

    public function testFluentSetterOverridesOptionAndCanBeReset(): void
    {
        $paginator = $this->layui([
            'url_formatter' => static fn (int $page): string => "/option/{$page}",
        ]);

        $this->assertStringContainsString('href="/option/4"', $paginator->render());

        $paginator->urlFormatter(static fn (int $page): string => "/fluent/{$page}");
        $this->assertStringContainsString('href="/fluent/4"', $paginator->render());
        $this->assertStringNotContainsString('/option/', $paginator->render());

        $paginator->urlFormatter(null);
        $this->assertStringContainsString('href="/list?page=4"', $paginator->render());
    }

    public function testFormatterReceivesPaginatorInstance(): void
    {
        $html = $this->layui([
            'url_formatter' => static fn (int $page, Driver $paginator): string => "/p/{$page}?rows=" . $paginator->listRows(),
        ])->render();

        $this->assertStringContainsString('href="/p/4?rows=10"', $html);
    }

    public function testSimpleModeUsesFormatter(): void
    {
        $html = $this->layui([
            'url_formatter' => static fn (int $page): string => "/simple/{$page}",
        ], 5, 100, 10, true)->render();

        $this->assertStringContainsString('href="/simple/4" class="layui-laypage-prev"', $html);
        $this->assertStringContainsString('href="/simple/6" class="layui-laypage-next"', $html);
        $this->assertStringNotContainsString('?page=', $html);
    }

    public function testGetUrlRangeUsesFormatter(): void
    {
        $paginator = $this->layui([
            'url_formatter' => static fn (int $page): string => "/custom/{$page}",
        ]);

        $this->assertSame([2 => '/custom/2', 3 => '/custom/3'], $paginator->getUrlRange(2, 3));
    }

    public function testCustomUrlIsEscaped(): void
    {
        $html = $this->layui([
            'url_formatter' => static fn (int $page): string => '/list?page=' . $page . '&kw=" onmouseover="alert(1)',
        ])->render();

        $this->assertStringNotContainsString('onmouseover="alert(1)"', $html);
        $this->assertStringContainsString('&quot; onmouseover=&quot;alert(1)', $html);
    }

    public function testSubclassCanOverrideFormatUrl(): void
    {
        $html = $this->make(FormatUrlDriver::class)->render();

        $this->assertStringContainsString('href="/override/4"', $html);
    }

    /**
     * @param class-string<Driver> $driver
     */
    private function make(string $driver, array $options = [], int $currentPage = 5, int $total = 100, int $listRows = 10, bool $simple = false): Driver
    {
        $options = array_merge([
            'path' => '/list',
            'var_page' => 'page',
            'query' => [],
            'fragment' => '',
        ], $options);

        $items = range(1, $simple ? $listRows + 1 : $listRows);

        return new $driver($items, $listRows, $currentPage, $total, $simple, $options);
    }

    private function layui(array $options = [], int $currentPage = 5, int $total = 100, int $listRows = 10, bool $simple = false): Layui
    {
        /** @var Layui $paginator */
        $paginator = $this->make(Layui::class, $options, $currentPage, $total, $listRows, $simple);

        return $paginator;
    }

    private function bootstrap6(array $options = []): Bootstrap6
    {
        /** @var Bootstrap6 $paginator */
        $paginator = $this->make(Bootstrap6::class, $options);

        return $paginator;
    }
}
