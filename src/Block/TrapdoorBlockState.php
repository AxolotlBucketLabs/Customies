<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use InvalidArgumentException;
use pocketmine\math\Facing;

final readonly class TrapdoorBlockState
{
    private const FACINGS = [Facing::NORTH, Facing::EAST, Facing::SOUTH, Facing::WEST];

    public function __construct(
        public int $facing,
        public bool $top,
        public bool $open,
    ) {
        if (!in_array($facing, self::FACINGS, true)) {
            throw new InvalidArgumentException("Trapdoor facing must be horizontal");
        }
    }

    /**
     * Returns all 16 states in facing, half, open order. Bottom, closed states come first for each facing.
     *
     * @return list<self>
     */
    public static function all(): array
    {
        $states = [];
        foreach (self::FACINGS as $facing) {
            foreach ([false, true] as $top) {
                foreach ([false, true] as $open) {
                    $states[] = new self($facing, $top, $open);
                }
            }
        }

        return $states;
    }
}
