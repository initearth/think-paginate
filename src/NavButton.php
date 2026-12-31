<?php

declare(strict_types=1);

namespace Initearth\ThinkPaginate;

use think\Paginator;

enum NavButton: string
{
    case First = 'first';
    case Previous = 'prev';
    case Next = 'next';
    case Last = 'last';

    public function label(Options $options): string
    {
        return match ($this) {
            self::First => $options->firstText,
            self::Previous => $options->prevText,
            self::Next => $options->nextText,
            self::Last => $options->lastText,
        };
    }

    public function isDisabled(Paginator $paginator): bool
    {
        return match ($this) {
            self::First, self::Previous => $paginator->currentPage() <= 1,
            self::Next, self::Last => !$paginator->hasMore(),
        };
    }

    public function targetPage(Paginator $paginator): int
    {
        return match ($this) {
            self::First => 1,
            self::Previous => $paginator->currentPage() - 1,
            self::Next => $paginator->currentPage() + 1,
            self::Last => $paginator->lastPage(),
        };
    }
}
