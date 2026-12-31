<?php

declare(strict_types=1);

namespace Initearth\ThinkPaginate\Tests;

use Initearth\ThinkPaginate\Options;
use PHPUnit\Framework\TestCase;

class OptionsTest extends TestCase
{
    public function testDefaults(): void
    {
        $options = Options::fromArray([]);

        $this->assertSame('上一页', $options->prevText);
        $this->assertSame('下一页', $options->nextText);
        $this->assertSame('', $options->firstText);
        $this->assertSame('', $options->lastText);
        $this->assertSame('…', $options->dotsText);
        $this->assertSame(3, $options->side);
        $this->assertSame('default', $options->theme);
        $this->assertFalse($options->showTotal);
        $this->assertSame('', $options->size);
    }

    public function testFalseAndNullHideLabels(): void
    {
        $options = Options::fromArray([
            'prev_text' => false,
            'next_text' => null,
            'first_text' => null,
            'last_text' => false,
            'dots_text' => '',
        ]);

        $this->assertSame('', $options->prevText);
        $this->assertSame('', $options->nextText);
        $this->assertSame('', $options->firstText);
        $this->assertSame('', $options->lastText);
        $this->assertSame('', $options->dotsText);
    }

    public function testSideIsClampedToAtLeastOne(): void
    {
        $this->assertSame(1, Options::fromArray(['side' => 0])->side);
        $this->assertSame(1, Options::fromArray(['side' => -5])->side);
        $this->assertSame(2, Options::fromArray(['side' => 2])->side);
    }

    public function testThemeIsNormalized(): void
    {
        $this->assertSame('blue', Options::fromArray(['theme' => 'blue'])->theme);
        $this->assertSame('default', Options::fromArray(['theme' => 'blue" onclick="alert(1)'])->theme);
        $this->assertSame('default', Options::fromArray(['theme' => "blue\n"])->theme);
    }

    public function testSizeIsNormalized(): void
    {
        $this->assertSame('sm', Options::fromArray(['size' => 'sm'])->size);
        $this->assertSame('lg', Options::fromArray(['size' => 'lg'])->size);
        $this->assertSame('', Options::fromArray(['size' => 'xl'])->size);
    }
}
