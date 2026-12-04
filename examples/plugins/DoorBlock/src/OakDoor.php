<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\DoorBlock;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Door;

final class OakDoor extends Door
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Oak Door", new BlockTypeInfo(BlockBreakInfo::axe(3.0)));
    }
}
