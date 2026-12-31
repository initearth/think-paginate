<?php

declare(strict_types=1);

namespace Initearth\ThinkPaginate\Tests;

use Initearth\ThinkPaginate\Driver\Layui;
use Initearth\ThinkPaginate\NavButton;
use Initearth\ThinkPaginate\Options;
use PHPUnit\Framework\TestCase;

class NavButtonTest extends TestCase
{
    public function testLabelsComeFromOptions(): void
    {
        $options = Options::fromArray([
            'first_text' => '首页',
            'prev_text' => '上一页',
            'next_text' => '下一页',
            'last_text' => '尾页',
        ]);

        $this->assertSame('首页', NavButton::First->label($options));
        $this->assertSame('上一页', NavButton::Previous->label($options));
        $this->assertSame('下一页', NavButton::Next->label($options));
        $this->assertSame('尾页', NavButton::Last->label($options));
    }

    public function testDisabledTargetsAndPages(): void
    {
        $first = $this->paginator(1);

        $this->assertTrue(NavButton::First->isDisabled($first));
        $this->assertTrue(NavButton::Previous->isDisabled($first));
        $this->assertFalse(NavButton::Next->isDisabled($first));
        $this->assertFalse(NavButton::Last->isDisabled($first));
        $this->assertSame(1, NavButton::First->targetPage($first));
        $this->assertSame(0, NavButton::Previous->targetPage($first));
        $this->assertSame(2, NavButton::Next->targetPage($first));
        $this->assertSame(10, NavButton::Last->targetPage($first));

        $last = $this->paginator(10);

        $this->assertFalse(NavButton::First->isDisabled($last));
        $this->assertFalse(NavButton::Previous->isDisabled($last));
        $this->assertTrue(NavButton::Next->isDisabled($last));
        $this->assertTrue(NavButton::Last->isDisabled($last));
        $this->assertSame(9, NavButton::Previous->targetPage($last));
        $this->assertSame(11, NavButton::Next->targetPage($last));
    }

    private function paginator(int $currentPage): Layui
    {
        return new Layui(range(1, 10), 10, $currentPage, 100, false, ['path' => '/list']);
    }
}
