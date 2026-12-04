<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\StairBlock;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Stair;

final class OakStair extends Stair
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Oak Stairs", new BlockTypeInfo(BlockBreakInfo::axe(2.0)));
    }
}
