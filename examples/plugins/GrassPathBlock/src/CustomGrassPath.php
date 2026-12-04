<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\GrassPathBlock;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\GrassPath;

final class CustomGrassPath extends GrassPath
{
    public const IDENTIFIER = "grasspathblock:grass_path";

    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Custom Grass Path", new BlockTypeInfo(BlockBreakInfo::shovel(0.65)));
    }
}
