<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use InvalidArgumentException;
use pocketmine\data\bedrock\block\BlockStateStringValues;
use pocketmine\math\Facing;

/** Maps Axolotl-MP horizontal facing integers to Bedrock cardinal direction strings. */
final class HorizontalFacingStateValue
{
    public const NORTH = BlockStateStringValues::MC_CARDINAL_DIRECTION_NORTH;
    public const EAST = BlockStateStringValues::MC_CARDINAL_DIRECTION_EAST;
    public const SOUTH = BlockStateStringValues::MC_CARDINAL_DIRECTION_SOUTH;
    public const WEST = BlockStateStringValues::MC_CARDINAL_DIRECTION_WEST;

    private function __construct() {}

    public static function fromNativeFacing(int $facing): string
    {
        return match ($facing) {
            Facing::NORTH => self::NORTH,
            Facing::EAST => self::EAST,
            Facing::SOUTH => self::SOUTH,
            Facing::WEST => self::WEST,
            default => throw new InvalidArgumentException("Block facing must be horizontal"),
        };
    }

    public static function toNativeFacing(string $value): int
    {
        return match ($value) {
            self::NORTH => Facing::NORTH,
            self::EAST => Facing::EAST,
            self::SOUTH => Facing::SOUTH,
            self::WEST => Facing::WEST,
            default => throw new InvalidArgumentException("Unknown horizontal facing value $value"),
        };
    }
}
