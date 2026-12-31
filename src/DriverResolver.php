<?php

declare(strict_types=1);

namespace Initearth\ThinkPaginate;

use Initearth\ThinkPaginate\Driver\Driver;
use InvalidArgumentException;
use ReflectionClass;
use ReflectionException;

final class DriverResolver
{
    /** @return class-string<Driver> */
    public static function resolve(string|DriverType|null $type = null): string
    {
        if ($type instanceof DriverType) {
            return $type->driverClass();
        }

        $type = trim($type ?? '');

        if ('' === $type) {
            return DriverType::Layui->driverClass();
        }

        $builtin = DriverType::tryFrom(strtolower($type));

        if (null !== $builtin) {
            return $builtin->driverClass();
        }

        $class = ltrim($type, '\\');

        try {
            $reflection = new ReflectionClass($class);
        } catch (ReflectionException) {
            throw new InvalidArgumentException(sprintf(
                '分页驱动 [%s] 不存在，可选值：%s',
                $type,
                implode('、', array_map(static fn (DriverType $item): string => $item->value, DriverType::cases()))
            ));
        }

        if ($reflection->isAbstract() || !$reflection->isSubclassOf(Driver::class)) {
            throw new InvalidArgumentException(sprintf('分页驱动 [%s] 必须继承 %s', $class, Driver::class));
        }

        /** @var class-string<Driver> $class */
        return $class;
    }
}
