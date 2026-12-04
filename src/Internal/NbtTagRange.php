<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Internal;

use InvalidArgumentException;

use function is_finite;

/** @internal */
final class NbtTagRange
{
    public const SIGNED_SHORT_MAX = 0x7fff;

    private const SIGNED_BYTE_MIN = -0x80;
    private const SIGNED_BYTE_MAX = 0x7f;
    private const SIGNED_INT_MIN = -0x80000000;
    private const SIGNED_INT_MAX = 0x7fffffff;

    public static function assertByte(int $value, string $field): void
    {
        self::assertRange($value, self::SIGNED_BYTE_MIN, self::SIGNED_BYTE_MAX, $field, "byte");
    }

    public static function assertInt(int $value, string $field): void
    {
        self::assertRange($value, self::SIGNED_INT_MIN, self::SIGNED_INT_MAX, $field, "IntTag");
    }

    public static function intFromFloat(float $value, string $field): int
    {
        if (!is_finite($value)) {
            throw new InvalidArgumentException("$field must fit a signed NBT IntTag");
        }

        $integer = (int) $value;
        self::assertInt($integer, $field);
        return $integer;
    }

    private static function assertRange(int $value, int $min, int $max, string $field, string $tagType): void
    {
        if ($value < $min || $value > $max) {
            throw new InvalidArgumentException("$field must fit a signed NBT $tagType");
        }
    }
}
