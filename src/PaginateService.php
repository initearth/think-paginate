<?php

declare(strict_types=1);

namespace Initearth\ThinkPaginate;

use Initearth\ThinkPaginate\Driver\Driver;
use think\Paginator;
use think\Service;

final class PaginateService extends Service
{
    public function register(): void
    {
        $defaults = require dirname(__DIR__) . '/config/paginate.php';
        $this->app->config->set(array_merge($defaults, $this->app->config->get('paginate', [])), 'paginate');

        $this->app->bind(Paginator::class, function (
            mixed $items,
            int $listRows,
            int $currentPage = 1,
            ?int $total = null,
            bool $simple = false,
            array $options = []
        ): Driver {
            $options = array_merge($this->app->config->get('paginate', []), $options);
            $driver = DriverResolver::resolve($options['type'] ?? null);

            return new $driver($items, $listRows, $currentPage, $total, $simple, $options);
        });
    }
}
