<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\FlowerBlock;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Flower;

final class Dandelion extends Flower
{
    public const IDENTIFIER = "flowerblock:dandelion";

    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Custom Dandelion", new BlockTypeInfo(BlockBreakInfo::instant()));
    }
}
