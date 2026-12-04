<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use InvalidArgumentException;
use pocketmine\block\utils\StairShape;
use pocketmine\math\Facing;

final readonly class StairBlockState
{
    private const FACINGS = [Facing::NORTH, Facing::EAST, Facing::SOUTH, Facing::WEST];

    public function __construct(
        public int $facing,
        public bool $upsideDown,
        public StairShape $shape,
    ) {
        if (!in_array($facing, self::FACINGS, true)) {
            throw new InvalidArgumentException("Stair facing must be horizontal");
        }
    }

    /**
     * Returns every combination in Customies order: north, east, south, west, with lower halves before upper halves
     * and shapes in straight, inner-left, inner-right, outer-left, outer-right order.
     *
     * @return list<self>
     */
    public static function all(): array
    {
        $states = [];
        $shapes = [
            StairShape::STRAIGHT,
            StairShape::INNER_LEFT,
            StairShape::INNER_RIGHT,
            StairShape::OUTER_LEFT,
            StairShape::OUTER_RIGHT,
        ];

        foreach (self::FACINGS as $facing) {
            foreach ([false, true] as $upsideDown) {
                foreach ($shapes as $shape) {
                    $states[] = new self($facing, $upsideDown, $shape);
                }
            }
        }

        return $states;
    }
}
