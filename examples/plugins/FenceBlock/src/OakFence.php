<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\FenceBlock;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Fence;

final class OakFence extends Fence
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Oak Fence", new BlockTypeInfo(BlockBreakInfo::axe(2.0)));
    }
}
