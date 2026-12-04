<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use InvalidArgumentException;
use pocketmine\block\Block;

final readonly class AgeableBlockState
{
    public function __construct(public int $age)
    {
        if ($age < 0) {
            throw new InvalidArgumentException("Block age cannot be negative");
        }
    }

    /**
     * Returns every age from zero through the configured maximum.
     *
     * @return list<self>
     */
    public static function all(int $maxAge): array
    {
        if ($maxAge < 0 || $maxAge > Block::INTERNAL_STATE_DATA_MASK) {
            throw new InvalidArgumentException("Maximum block age exceeds the runtime block state capacity");
        }

        $states = [];
        for ($age = 0; $age <= $maxAge; ++$age) {
            $states[] = new self($age);
        }

        return $states;
    }
}
