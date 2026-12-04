<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\FurnaceBlock;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Furnace;
use pocketmine\crafting\FurnaceType;
use pocketmine\item\ToolTier;

final class StoneFurnace extends Furnace
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct(
            $identifier,
            "Stone Furnace",
            new BlockTypeInfo(BlockBreakInfo::pickaxe(3.5, ToolTier::WOOD)),
            FurnaceType::FURNACE,
        );
    }
}
