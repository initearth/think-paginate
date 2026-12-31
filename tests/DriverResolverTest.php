<?php

declare(strict_types=1);

namespace Initearth\ThinkPaginate\Tests;

use Initearth\ThinkPaginate\Driver\Bootstrap6;
use Initearth\ThinkPaginate\Driver\Driver;
use Initearth\ThinkPaginate\Driver\Layui;
use Initearth\ThinkPaginate\DriverResolver;
use Initearth\ThinkPaginate\DriverType;
use Initearth\ThinkPaginate\Tests\Fixtures\CustomDriver;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class DriverResolverTest extends TestCase
{
    public function testResolveDefaultDriver(): void
    {
        $this->assertSame(Layui::class, DriverResolver::resolve());
        $this->assertSame(Layui::class, DriverResolver::resolve(null));
        $this->assertSame(Layui::class, DriverResolver::resolve(''));
        $this->assertSame(Layui::class, DriverResolver::resolve('   '));
    }

    public function testResolveBuiltinDrivers(): void
    {
        $this->assertSame(Layui::class, DriverResolver::resolve('layui'));
        $this->assertSame(Layui::class, DriverResolver::resolve('LAYUI'));
        $this->assertSame(Layui::class, DriverResolver::resolve(DriverType::Layui));
        $this->assertSame(Bootstrap6::class, DriverResolver::resolve('bootstrap6'));
        $this->assertSame(Bootstrap6::class, DriverResolver::resolve('BOOTSTRAP6'));
        $this->assertSame(Bootstrap6::class, DriverResolver::resolve(DriverType::Bootstrap6));
    }

    public function testResolveFullClassName(): void
    {
        $this->assertSame(Layui::class, DriverResolver::resolve(Layui::class));
        $this->assertSame(Layui::class, DriverResolver::resolve('\\' . Layui::class));
        $this->assertSame(CustomDriver::class, DriverResolver::resolve(CustomDriver::class));
    }

    public function testRemovedAliasesAreRejected(): void
    {
        foreach (['bootstrap', 'bs', 'bs6'] as $type) {
            try {
                DriverResolver::resolve($type);
                $this->fail(sprintf('驱动 [%s] 不应再被支持', $type));
            } catch (InvalidArgumentException $e) {
                $this->assertStringContainsString($type, $e->getMessage());
                $this->assertStringContainsString('layui、bootstrap6', $e->getMessage());
            }
        }
    }

    public function testResolveUnknownDriverThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);

        DriverResolver::resolve('not-exists');
    }

    public function testResolveNonDriverClassThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);

        DriverResolver::resolve(\stdClass::class);
    }

    public function testResolveAbstractDriverThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);

        DriverResolver::resolve(Driver::class);
    }
}
