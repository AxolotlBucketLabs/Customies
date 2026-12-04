<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use InvalidArgumentException;
use pocketmine\math\Facing;

final readonly class FenceGateBlockState
{
    private const FACINGS = [Facing::NORTH, Facing::EAST, Facing::SOUTH, Facing::WEST];

    public function __construct(
        public int $facing,
        public bool $open,
        public bool $inWall,
    ) {
        if (!in_array($facing, self::FACINGS, true)) {
            throw new InvalidArgumentException("Fence gate facing must be horizontal");
        }
    }

    /**
     * Returns all 16 combinations in north, east, south, west facing order, with closed and out-of-wall states first.
     *
     * @return list<self>
     */
    public static function all(): array
    {
        $states = [];
        foreach (self::FACINGS as $facing) {
            foreach ([false, true] as $open) {
                foreach ([false, true] as $inWall) {
                    $states[] = new self($facing, $open, $inWall);
                }
            }
        }

        return $states;
    }
}
