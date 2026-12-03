<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomFood;

use pocketmine\item\Food;
use pocketmine\item\ItemIdentifier;

final class HardBiscuit extends Food
{
    public function __construct(ItemIdentifier $identifier)
    {
        parent::__construct($identifier, "Hard Biscuit");
    }

    public function getFoodRestore(): int
    {
        return 5;
    }

    public function getSaturationRestore(): float
    {
        return 6.0;
    }
}
