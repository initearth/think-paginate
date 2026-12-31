<?php

declare(strict_types=1);

namespace Initearth\ThinkPaginate\Driver;

use Initearth\ThinkPaginate\NavButton;

final class Layui extends Driver
{
    protected function wrap(string $html): string
    {
        if (!$this->simple && $this->config->showTotal) {
            $html .= '<span class="layui-laypage-count">共 ' . $this->total() . ' 条</span>';
        }

        return '<div class="layui-box layui-laypage layui-laypage-' . $this->config->theme . '">' . $html . '</div>';
    }

    protected function renderPageLink(string $url, string $label, ?NavButton $button = null): string
    {
        $class = null === $button ? '' : ' class="layui-laypage-' . $button->value . '"';

        return '<a href="' . $url . '"' . $class . '>' . $label . '</a>';
    }

    protected function renderDisabled(string $label, ?NavButton $button = null): string
    {
        if (null !== $button) {
            return '<a href="javascript:;" class="layui-laypage-' . $button->value . ' layui-disabled">'
                . $label . '</a>';
        }

        return '<span class="layui-laypage-spr">' . $label . '</span>';
    }

    protected function renderCurrentPage(string $label): string
    {
        return '<span class="layui-laypage-curr"><em class="layui-laypage-em"></em><em>'
            . $label . '</em></span>';
    }
}
