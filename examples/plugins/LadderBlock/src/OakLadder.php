<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\LadderBlock;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Ladder;

final class OakLadder extends Ladder
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Oak Ladder", new BlockTypeInfo(BlockBreakInfo::axe(0.4)));
    }
}
