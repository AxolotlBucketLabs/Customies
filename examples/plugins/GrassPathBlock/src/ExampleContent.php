<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\GrassPathBlock;

use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockMaterialInstance;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use pocketmine\block\BlockIdentifier;
use pocketmine\inventory\CreativeCategory;

final class ExampleContent
{
    public const BLOCK_ID = CustomGrassPath::IDENTIFIER;
    public const GEOMETRY = "geometry.grasspathblock.grass_path";
    public const MATERIAL_TOP = "grass_path_top";
    public const MATERIAL_SIDE = "grass_path_side";
    public const MATERIAL_BOTTOM = "grass_path_bottom";

    public static function register(BlockRegistry $blocks): void
    {
        $blocks->register(BlockDefinition::customGeometry(
            identifier: self::BLOCK_ID,
            factory: static fn(int $typeId): CustomGrassPath => new CustomGrassPath(new BlockIdentifier($typeId)),
            geometryIdentifier: self::GEOMETRY,
            materials: [
                self::MATERIAL_TOP => BlockMaterialInstance::opaque("grasspathblock:grass_path_top"),
                self::MATERIAL_SIDE => BlockMaterialInstance::opaque("grasspathblock:grass_path_side"),
                self::MATERIAL_BOTTOM => BlockMaterialInstance::opaque("grasspathblock:grass_path_bottom"),
            ],
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::NATURE),
        ));
    }
}
