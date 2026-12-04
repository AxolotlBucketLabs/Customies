<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CropBlock;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Crops;
use pocketmine\item\Item;
use pocketmine\item\VanillaItems;

final class CustomWheatCrop extends Crops
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Custom Wheat", new BlockTypeInfo(BlockBreakInfo::instant()));
    }

    public function getDropsForCompatibleTool(Item $item): array
    {
        if ($this->getAge() >= self::MAX_AGE) {
            return [VanillaItems::WHEAT(), VanillaItems::WHEAT_SEEDS()];
        }

        return [VanillaItems::WHEAT_SEEDS()];
    }
}
