<?php

namespace Common\Enums\Concerns;

/**
 * @method static array cases()
 */
trait HasValue
{
    public static function values(): array
    {
        return array_column(static::cases(), 'value');
    }
}
