<?php

declare(strict_types=1);

namespace Initearth\ThinkPaginate\Driver;

use Closure;
use Initearth\ThinkPaginate\NavButton;
use Initearth\ThinkPaginate\Options;
use think\Paginator;

abstract class Driver extends Paginator
{
    protected readonly Options $config;

    private ?Closure $urlFormatter;

    public function __construct(mixed $items, int $listRows, int $currentPage = 1, ?int $total = null, bool $simple = false, array $options = [])
    {
        parent::__construct($items, $listRows, $currentPage, $total, $simple, $options);

        $this->config = Options::fromArray($options);
        $formatter = $options['url_formatter'] ?? null;
        $this->urlFormatter = is_callable($formatter) ? Closure::fromCallable($formatter) : null;
    }

    final public function render(): string
    {
        return $this->hasPages() ? $this->wrap($this->renderLinks()) : '';
    }

    /**
     * 设置自定义链接生成器，传入 null 恢复 ThinkPHP 默认格式。
     *
     * @param (callable(int, static): string)|null $formatter
     */
    public function urlFormatter(?callable $formatter = null): static
    {
        $this->urlFormatter = null === $formatter ? null : Closure::fromCallable($formatter);

        return $this;
    }

    /** 生成页码链接；可重写此方法或在配置/运行时传入 url_formatter 回调。 */
    protected function formatUrl(int $page): string
    {
        return null !== $this->urlFormatter
            ? ($this->urlFormatter)($page, $this)
            : parent::url($page);
    }

    /** @return array<int, string> */
    public function getUrlRange(int $start, int $end): array
    {
        $urls = [];

        for ($page = $start; $page <= $end; ++$page) {
            $urls[$page] = $this->formatUrl($page);
        }

        return $urls;
    }

    private function renderLinks(): string
    {
        if ($this->simple) {
            return $this->renderNavigation(NavButton::Previous)
                . $this->renderNavigation(NavButton::Next);
        }

        return $this->renderNavigation(NavButton::First)
            . $this->renderNavigation(NavButton::Previous)
            . $this->renderPages()
            . $this->renderNavigation(NavButton::Next)
            . $this->renderNavigation(NavButton::Last);
    }

    private function renderNavigation(NavButton $button): string
    {
        $label = $button->label($this->config);

        if ('' === $label) {
            return '';
        }

        return $button->isDisabled($this)
            ? $this->renderDisabled($this->escape($label), $button)
            : $this->renderPageLink($this->escape($this->formatUrl($button->targetPage($this))), $this->escape($label), $button);
    }

    private function renderPages(): string
    {
        $html = '';
        $current = $this->currentPage();

        foreach ($this->pageRanges() as $index => [$start, $end]) {
            if ($index > 0) {
                $html .= $this->renderDots();
            }

            for ($page = $start; $page <= $end; ++$page) {
                $html .= $page === $current
                    ? $this->renderCurrentPage($this->escape((string) $page))
                    : $this->renderPageLink($this->escape($this->formatUrl($page)), $this->escape((string) $page));
            }
        }

        return $html;
    }

    /**
     * 合并首尾固定页码与当前页滑动窗口，返回递增的连续页码区间。
     *
     * 三段区间天然按起点递增，无需排序。
     *
     * @return list<array{int, int}>
     */
    private function pageRanges(): array
    {
        $lastPage = $this->lastPage();
        $current = $this->currentPage();
        $side = max(1, $this->config->side);

        $merged = [];

        foreach ([
            [1, min(2, $lastPage)],
            [max(1, $current - $side), min($lastPage, $current + $side)],
            [max(1, $lastPage - 1), $lastPage],
        ] as [$start, $end]) {
            $last = array_key_last($merged);

            if (null !== $last && $start <= $merged[$last][1] + 1) {
                $merged[$last][1] = max($merged[$last][1], $end);
            } else {
                $merged[] = [$start, $end];
            }
        }

        return $merged;
    }

    protected function renderDots(): string
    {
        return $this->renderDisabled($this->escape($this->config->dotsText));
    }

    /** 转义供 HTML 片段使用的动态值；驱动钩子接收到的 URL 与文本已由此方法处理。 */
    protected function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    abstract protected function wrap(string $html): string;

    abstract protected function renderPageLink(string $url, string $label, ?NavButton $button = null): string;

    abstract protected function renderDisabled(string $label, ?NavButton $button = null): string;

    abstract protected function renderCurrentPage(string $label): string;
}
