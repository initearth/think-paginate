<?php

declare(strict_types=1);

namespace Initearth\ThinkPaginate;

use Initearth\ThinkPaginate\Driver\Bootstrap6;
use Initearth\ThinkPaginate\Driver\Driver;
use Initearth\ThinkPaginate\Driver\Layui;

enum DriverType: string
{
    case Layui = 'layui';
    case Bootstrap6 = 'bootstrap6';

    /** @return class-string<Driver> */
    public function driverClass(): string
    {
        return match ($this) {
            self::Layui => Layui::class,
            self::Bootstrap6 => Bootstrap6::class,
        };
    }
}
