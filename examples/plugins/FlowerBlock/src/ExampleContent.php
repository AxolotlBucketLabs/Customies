<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\FlowerBlock;

use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockMaterialInstance;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use pocketmine\block\BlockIdentifier;
use pocketmine\inventory\CreativeCategory;

final class ExampleContent
{
    public const BLOCK_ID = Dandelion::IDENTIFIER;
    public const TEXTURE = "flowerblock:dandelion";
    public const MATERIAL = "flower";
    public const GEOMETRY = "geometry.flowerblock.dandelion";

    public static function register(BlockRegistry $blocks): void
    {
        $blocks->register(BlockDefinition::customGeometry(
            identifier: self::BLOCK_ID,
            factory: static fn(int $typeId): Dandelion => new Dandelion(new BlockIdentifier($typeId)),
            geometryIdentifier: self::GEOMETRY,
            materials: [
                self::MATERIAL => BlockMaterialInstance::alphaTestSingleSided(self::TEXTURE),
            ],
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::NATURE),
        ));
    }
}
