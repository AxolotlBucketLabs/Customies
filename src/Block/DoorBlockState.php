<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use InvalidArgumentException;
use pocketmine\math\Facing;

final readonly class DoorBlockState
{
    private const FACINGS = [Facing::NORTH, Facing::EAST, Facing::SOUTH, Facing::WEST];

    public function __construct(
        public int $facing,
        public bool $top,
        public bool $hingeRight,
        public bool $open,
    ) {
        if (!in_array($facing, self::FACINGS, true)) {
            throw new InvalidArgumentException("Door facing must be horizontal");
        }
    }

    /**
     * Returns all 32 states in facing, half, hinge, open order. Lower halves, left hinges, and closed states come first.
     *
     * @return list<self>
     */
    public static function all(): array
    {
        $states = [];
        foreach (self::FACINGS as $facing) {
            foreach ([false, true] as $top) {
                foreach ([false, true] as $hingeRight) {
                    foreach ([false, true] as $open) {
                        $states[] = new self($facing, $top, $hingeRight, $open);
                    }
                }
            }
        }

        return $states;
    }
}
