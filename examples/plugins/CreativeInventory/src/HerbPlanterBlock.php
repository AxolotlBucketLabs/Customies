<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CreativeInventory;

use pocketmine\block\Block;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;

final class HerbPlanterBlock extends Block
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Herb Planter", new BlockTypeInfo(new BlockBreakInfo(0.6)));
    }
}
