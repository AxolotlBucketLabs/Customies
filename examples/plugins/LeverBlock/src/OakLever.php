<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\LeverBlock;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Lever;

final class OakLever extends Lever
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Oak Lever", new BlockTypeInfo(new BlockBreakInfo(0.5)));
    }
}
