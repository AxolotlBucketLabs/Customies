<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\WallBlock;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Wall;
use pocketmine\item\ToolTier;

final class StoneWall extends Wall
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Stone Wall", new BlockTypeInfo(BlockBreakInfo::pickaxe(2.0, ToolTier::WOOD)));
    }
}
