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

    public function __construct($items, int $listRows, int $currentPage = 1, ?int $total = null, bool $simple = false, array $options = [])
    {
        parent::__construct($items, $listRows, $currentPage, $total, $simple, $options);

        $this->config = Options::fromArray($options);
        $this->urlFormatter = $this->config->urlFormatter;
    }

    final public function render(): string
    {
        if (!$this->hasPages()) {
            return '';
        }

        return $this->wrap($this->renderLinks());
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
        if (null !== $this->urlFormatter) {
            return ($this->urlFormatter)($page, $this);
        }

        return parent::url($page);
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
        $label = match ($button) {
            NavButton::First => $this->config->firstText,
            NavButton::Previous => $this->config->prevText,
            NavButton::Next => $this->config->nextText,
            NavButton::Last => $this->config->lastText,
        };

        if ('' === $label) {
            return '';
        }

        $disabled = match ($button) {
            NavButton::First, NavButton::Previous => $this->currentPage() <= 1,
            NavButton::Next, NavButton::Last => !$this->hasMore,
        };

        if ($disabled) {
            return $this->renderDisabled($label, $button);
        }

        $target = match ($button) {
            NavButton::First => 1,
            NavButton::Previous => $this->currentPage() - 1,
            NavButton::Next => $this->currentPage() + 1,
            NavButton::Last => $this->lastPage(),
        };

        return $this->renderPageLink($this->formatUrl($target), $label, $button);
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
                    ? $this->renderCurrentPage((string) $page)
                    : $this->renderPageLink($this->formatUrl($page), (string) $page);
            }
        }

        return $html;
    }

    /**
     * 计算首尾固定页码与当前页滑动窗口合并后的连续页码区间。
     *
     * @return list<array{int, int}>
     */
    private function pageRanges(): array
    {
        $lastPage = $this->lastPage();
        $current = $this->currentPage();
        $side = max(1, $this->config->side);

        $ranges = [
            [1, min(2, $lastPage)],
            [max(1, $current - $side), min($lastPage, $current + $side)],
            [max(1, $lastPage - 1), $lastPage],
        ];

        usort($ranges, static fn (array $a, array $b): int => $a[0] <=> $b[0]);

        $merged = [];
        foreach ($ranges as [$start, $end]) {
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
        return $this->renderDisabled($this->config->dotsText);
    }

    protected function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    abstract protected function wrap(string $html): string;

    abstract protected function renderPageLink(string $url, string $label, ?NavButton $button = null): string;

    abstract protected function renderDisabled(string $label, ?NavButton $button = null): string;

    abstract protected function renderCurrentPage(string $label): string;
}
