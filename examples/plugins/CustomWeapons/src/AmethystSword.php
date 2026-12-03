<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomWeapons;

use pocketmine\item\ItemIdentifier;
use pocketmine\item\Sword;
use pocketmine\item\ToolTier;

final class AmethystSword extends Sword
{
    public function __construct(ItemIdentifier $identifier)
    {
        parent::__construct($identifier, "Amethyst Sword", ToolTier::DIAMOND);
    }
}
