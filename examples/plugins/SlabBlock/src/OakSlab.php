<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\SlabBlock;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Slab;

final class OakSlab extends Slab
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Oak", new BlockTypeInfo(BlockBreakInfo::axe(2.0)));
    }
}
