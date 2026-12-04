<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\LeavesBlock;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Leaves;
use pocketmine\block\utils\LeavesType;

final class OakLeaves extends Leaves
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct(
            $identifier,
            "Oak Leaves",
            new BlockTypeInfo(new BlockBreakInfo(0.2)),
            LeavesType::OAK,
        );
    }
}
