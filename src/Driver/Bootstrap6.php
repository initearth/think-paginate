<?php

declare(strict_types=1);

namespace Initearth\ThinkPaginate\Driver;

use Initearth\ThinkPaginate\NavButton;

final class Bootstrap6 extends Driver
{
    protected function wrap(string $html): string
    {
        $size = match ($this->config->size) {
            'sm' => ' pagination-sm',
            'lg' => ' pagination-lg',
            default => '',
        };

        return '<ul class="pagination' . $size . '">' . $html . '</ul>';
    }

    protected function renderPageLink(string $url, string $label, ?NavButton $button = null): string
    {
        return '<li class="page-item"><a class="page-link" href="' . $this->escape($url) . '">'
            . $this->escape($label) . '</a></li>';
    }

    protected function renderDisabled(string $label, ?NavButton $button = null): string
    {
        return '<li class="page-item disabled"><span class="page-link">' . $this->escape($label) . '</span></li>';
    }

    protected function renderCurrentPage(string $label): string
    {
        return '<li class="page-item active" aria-current="page"><span class="page-link">'
            . $this->escape($label) . '</span></li>';
    }
}
