<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\HopperBlock;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Hopper;
use pocketmine\item\ToolTier;

final class StoneHopper extends Hopper
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Stone Hopper", new BlockTypeInfo(BlockBreakInfo::pickaxe(3.0, ToolTier::WOOD)));
    }
}
