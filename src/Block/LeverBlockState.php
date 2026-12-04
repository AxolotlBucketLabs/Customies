<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use pocketmine\block\utils\LeverFacing;

final readonly class LeverBlockState
{
    public function __construct(
        public LeverFacing $facing,
        public bool $activated,
    ) {}

    /**
     * Returns all 16 states in Axolotl-MP LeverFacing order, with inactive states before active states.
     *
     * @return list<self>
     */
    public static function all(): array
    {
        $states = [];
        foreach (LeverFacing::cases() as $facing) {
            foreach ([false, true] as $activated) {
                $states[] = new self($facing, $activated);
            }
        }

        return $states;
    }
}
