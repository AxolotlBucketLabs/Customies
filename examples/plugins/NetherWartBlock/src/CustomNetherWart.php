<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\NetherWartBlock;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\NetherWartPlant;

final class CustomNetherWart extends NetherWartPlant
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Custom Nether Wart", new BlockTypeInfo(BlockBreakInfo::instant()));
    }
}
