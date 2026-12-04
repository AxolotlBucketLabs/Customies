<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use pocketmine\math\Facing;

final readonly class ButtonBlockState
{
    /** @var list<int> */
    private const FACINGS = [
        Facing::DOWN,
        Facing::UP,
        Facing::NORTH,
        Facing::SOUTH,
        Facing::WEST,
        Facing::EAST,
    ];

    public function __construct(
        public int $facing,
        public bool $pressed,
    ) {
        AnyFacingStateValue::fromNativeFacing($facing);
    }

    /**
     * Returns all 12 combinations in down, up, north, south, west, east order, with unpressed before pressed.
     *
     * @return list<self>
     */
    public static function all(): array
    {
        $states = [];
        foreach (self::FACINGS as $facing) {
            foreach ([false, true] as $pressed) {
                $states[] = new self($facing, $pressed);
            }
        }

        return $states;
    }
}
