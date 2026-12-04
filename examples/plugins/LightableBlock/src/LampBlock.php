<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\LightableBlock;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\RedstoneLamp;

final class LampBlock extends RedstoneLamp
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Redstone Lamp", new BlockTypeInfo(BlockBreakInfo::pickaxe(0.3)));
    }
}
