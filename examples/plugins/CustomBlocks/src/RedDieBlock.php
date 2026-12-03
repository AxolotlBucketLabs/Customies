<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomBlocks;

use pocketmine\block\Block;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;

final class RedDieBlock extends Block
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Red Die", new BlockTypeInfo(new BlockBreakInfo(1.5)));
    }
}
