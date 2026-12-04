<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use InvalidArgumentException;
use pocketmine\math\Axis;

final readonly class PillarBlockState
{
    private const AXES = [Axis::X, Axis::Y, Axis::Z];

    public function __construct(public int $axis)
    {
        if (!in_array($axis, self::AXES, true)) {
            throw new InvalidArgumentException("Pillar axis must be X, Y, or Z");
        }
    }

    /**
     * Returns the three pillar axes in Bedrock value order.
     *
     * @return list<self>
     */
    public static function all(): array
    {
        return array_map(static fn(int $axis): self => new self($axis), self::AXES);
    }
}
