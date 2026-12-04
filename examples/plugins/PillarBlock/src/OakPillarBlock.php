<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\PillarBlock;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Opaque;
use pocketmine\block\utils\PillarRotation;
use pocketmine\block\utils\PillarRotationTrait;

final class OakPillarBlock extends Opaque implements PillarRotation
{
    use PillarRotationTrait;

    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Oak Pillar", new BlockTypeInfo(BlockBreakInfo::axe(2.0)));
    }
}
