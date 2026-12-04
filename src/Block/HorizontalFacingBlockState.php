<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use InvalidArgumentException;
use pocketmine\math\Facing;

final readonly class HorizontalFacingBlockState
{
    private const FACINGS = [Facing::NORTH, Facing::EAST, Facing::SOUTH, Facing::WEST];

    public function __construct(public int $facing)
    {
        if (!in_array($facing, self::FACINGS, true)) {
            throw new InvalidArgumentException("Block facing must be horizontal");
        }
    }

    /**
     * Returns the four horizontal directions in north, east, south, west order.
     *
     * @return list<self>
     */
    public static function all(): array
    {
        return array_map(static fn(int $facing): self => new self($facing), self::FACINGS);
    }
}
