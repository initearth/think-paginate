<?php

declare(strict_types=1);

namespace Initearth\ThinkPaginate\Tests\Fixtures;

use Initearth\ThinkPaginate\Driver\Driver;
use Initearth\ThinkPaginate\NavButton;

final class FormatUrlDriver extends Driver
{
    protected function formatUrl(int $page): string
    {
        return "/override/{$page}";
    }

    protected function wrap(string $html): string
    {
        return '<nav>' . $html . '</nav>';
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
        return '<strong>' . $label . '</strong>';
    }
}
