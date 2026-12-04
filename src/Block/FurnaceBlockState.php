<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use InvalidArgumentException;
use pocketmine\math\Facing;

final readonly class FurnaceBlockState
{
    /** @var list<int> */
    private const FACINGS = [Facing::NORTH, Facing::EAST, Facing::SOUTH, Facing::WEST];

    public function __construct(
        public int $facing,
        public bool $lit,
    ) {
        if (!in_array($facing, self::FACINGS, true)) {
            throw new InvalidArgumentException("Furnace facing must be horizontal");
        }
    }

    /**
     * Returns all eight combinations in north, east, south, west order, with unlit before lit.
     *
     * @return list<self>
     */
    public static function all(): array
    {
        $states = [];
        foreach (self::FACINGS as $facing) {
            foreach ([false, true] as $lit) {
                $states[] = new self($facing, $lit);
            }
        }

        return $states;
    }
}
