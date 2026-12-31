<?php

declare(strict_types=1);

namespace Initearth\ThinkPaginate;

enum NavButton: string
{
    case First = 'first';
    case Previous = 'prev';
    case Next = 'next';
    case Last = 'last';
}
