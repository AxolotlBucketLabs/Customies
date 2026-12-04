<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\GrassPathBlock;

use AxolotlBucketLabs\Customies\BlockDefinition;
use AxolotlBucketLabs\Customies\BlockMaterialInstance;
use AxolotlBucketLabs\Customies\BlockPalette;
use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\registry\BlockRegistry;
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
        $palette = BlockPalette::customGeometry(
            geometryIdentifier: self::GEOMETRY,
            materials: [
                self::MATERIAL_TOP => BlockMaterialInstance::opaque("grasspathblock:grass_path_top"),
                self::MATERIAL_SIDE => BlockMaterialInstance::opaque("grasspathblock:grass_path_side"),
                self::MATERIAL_BOTTOM => BlockMaterialInstance::opaque("grasspathblock:grass_path_bottom"),
            ],
        );

        $blocks->register(new BlockDefinition(
            identifier: self::BLOCK_ID,
            factory: static fn(int $typeId): CustomGrassPath => new CustomGrassPath(new BlockIdentifier($typeId)),
            palette: $palette,
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::NATURE),
        ));
    }
}
