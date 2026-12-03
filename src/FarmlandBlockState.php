<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use InvalidArgumentException;
use pocketmine\block\Farmland;

final readonly class FarmlandBlockState
{
    public function __construct(public int $wetness)
    {
        if ($wetness < 0 || $wetness > Farmland::MAX_WETNESS) {
            throw new InvalidArgumentException("Farmland wetness must be between zero and " . Farmland::MAX_WETNESS);
        }
    }

    /**
     * Returns all moisture levels from dry through fully hydrated.
     *
     * @return list<self>
     */
    public static function all(): array
    {
        $states = [];
        for ($wetness = 0; $wetness <= Farmland::MAX_WETNESS; ++$wetness) {
            $states[] = new self($wetness);
        }

        return $states;
    }
}
