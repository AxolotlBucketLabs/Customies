<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\LanternBlock;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Lantern;

final class OakLantern extends Lantern
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Oak Lantern", new BlockTypeInfo(BlockBreakInfo::axe(2.0)), 15);
    }
}
