<?php

declare(strict_types=1);

namespace Initearth\ThinkPaginate;

final readonly class Options
{
    public function __construct(
        public string $prevText = '上一页',
        public string $nextText = '下一页',
        public string $firstText = '',
        public string $lastText = '',
        public string $dotsText = '…',
        public int $side = 3,
        public string $theme = 'default',
        public bool $showTotal = false,
        public string $size = '',
    ) {
    }

    public static function fromArray(array $options): self
    {
        return new self(
            prevText: self::label($options, 'prev_text', '上一页'),
            nextText: self::label($options, 'next_text', '下一页'),
            firstText: self::label($options, 'first_text', ''),
            lastText: self::label($options, 'last_text', ''),
            dotsText: self::label($options, 'dots_text', '…'),
            side: max(1, (int) ($options['side'] ?? 3)),
            theme: self::theme($options['theme'] ?? 'default'),
            showTotal: (bool) ($options['show_total'] ?? false),
            size: match ($options['size'] ?? '') {
                'sm', 'lg' => $options['size'],
                default => '',
            },
        );
    }

    private static function label(array $options, string $key, string $default): string
    {
        if (!array_key_exists($key, $options)) {
            return $default;
        }

        $value = $options[$key];

        return false === $value || null === $value ? '' : (string) $value;
    }

    private static function theme(mixed $value): string
    {
        $theme = (string) $value;

        return preg_match('/^[a-zA-Z0-9_-]+\z/', $theme) ? $theme : 'default';
    }
}
