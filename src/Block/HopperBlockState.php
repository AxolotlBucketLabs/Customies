<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use InvalidArgumentException;
use pocketmine\math\Facing;

final readonly class HopperBlockState
{
    /** @var list<int> */
    private const FACINGS = [
        Facing::DOWN,
        Facing::NORTH,
        Facing::SOUTH,
        Facing::WEST,
        Facing::EAST,
    ];

    public function __construct(
        public int $facing,
        public bool $powered,
    ) {
        if ($facing === Facing::UP) {
            throw new InvalidArgumentException("A hopper cannot face upward");
        }
        AnyFacingStateValue::fromNativeFacing($facing);
    }

    /**
     * Returns all ten combinations in down, north, south, west, east order, with unpowered before powered.
     *
     * @return list<self>
     */
    public static function all(): array
    {
        $states = [];
        foreach (self::FACINGS as $facing) {
            foreach ([false, true] as $powered) {
                $states[] = new self($facing, $powered);
            }
        }

        return $states;
    }
}
