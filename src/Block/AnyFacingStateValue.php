<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use InvalidArgumentException;
use pocketmine\math\Facing;

/**
 * Maps Axolotl-MP facing values to the pinned Bedrock integer state values.
 *
 * @see https://github.com/axolotl-pm/PocketMine-MP/blob/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd/src/data/bedrock/block/convert/property/ValueMappings.php
 */
final class AnyFacingStateValue
{
    public const DOWN = 0;
    public const UP = 1;
    public const NORTH = 2;
    public const SOUTH = 3;
    public const WEST = 4;
    public const EAST = 5;

    private function __construct() {}

    public static function fromNativeFacing(int $facing): int
    {
        return match ($facing) {
            Facing::DOWN => self::DOWN,
            Facing::UP => self::UP,
            Facing::NORTH => self::NORTH,
            Facing::SOUTH => self::SOUTH,
            Facing::WEST => self::WEST,
            Facing::EAST => self::EAST,
            default => throw new InvalidArgumentException("Block facing must be one of the six directions"),
        };
    }

    public static function toNativeFacing(int $value): int
    {
        return match ($value) {
            self::DOWN => Facing::DOWN,
            self::UP => Facing::UP,
            self::NORTH => Facing::NORTH,
            self::SOUTH => Facing::SOUTH,
            self::WEST => Facing::WEST,
            self::EAST => Facing::EAST,
            default => throw new InvalidArgumentException("Unknown six-way facing value $value"),
        };
    }
}
