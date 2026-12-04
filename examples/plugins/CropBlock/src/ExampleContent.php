<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CropBlock;

use AxolotlBucketLabs\Customies\Block\BlockMaterialInstance;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\BlockPermutation;
use AxolotlBucketLabs\Customies\Block\BlockStateCondition;
use AxolotlBucketLabs\Customies\Block\CropBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use pocketmine\block\BlockIdentifier;
use pocketmine\inventory\CreativeCategory;

final class ExampleContent
{
    public const BLOCK_ID = "cropblock:wheat";
    public const AGE_PROPERTY = "cropblock:age";
    private const GEOMETRY = "geometry.cropblock.wheat";
    private const MATERIAL = "crop";

    private const TEXTURE_STAGE_0 = "cropblock:wheat_stage_0";
    private const TEXTURE_STAGE_1 = "cropblock:wheat_stage_1";
    private const TEXTURE_STAGE_2 = "cropblock:wheat_stage_2";
    private const TEXTURE_STAGE_3 = "cropblock:wheat_stage_3";
    private const TEXTURE_STAGE_4 = "cropblock:wheat_stage_4";
    private const TEXTURE_STAGE_5 = "cropblock:wheat_stage_5";
    private const TEXTURE_STAGE_6 = "cropblock:wheat_stage_6";
    private const TEXTURE_STAGE_7 = "cropblock:wheat_stage_7";

    /** @var list<string> */
    private const STAGE_TEXTURES = [
        self::TEXTURE_STAGE_0,
        self::TEXTURE_STAGE_1,
        self::TEXTURE_STAGE_2,
        self::TEXTURE_STAGE_3,
        self::TEXTURE_STAGE_4,
        self::TEXTURE_STAGE_5,
        self::TEXTURE_STAGE_6,
        self::TEXTURE_STAGE_7,
    ];

    public static function register(BlockRegistry $blocks): void
    {
        $blocks->register(CropBlockDefinitionFactory::create(
            identifier: self::BLOCK_ID,
            agePropertyName: self::AGE_PROPERTY,
            className: CustomWheatCrop::class,
            factory: static fn(int $typeId): CustomWheatCrop => new CustomWheatCrop(new BlockIdentifier($typeId)),
            palette: self::createPalette(),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::NATURE),
        ));
    }

    private static function createPalette(): BlockPalette
    {
        $palette = BlockPalette::fullCube(self::TEXTURE_STAGE_0)
            ->withCustomGeometry(self::GEOMETRY)
            ->withMaterialInstances([
                self::MATERIAL => BlockMaterialInstance::alphaTestSingleSided(self::TEXTURE_STAGE_0),
            ]);

        $permutations = [];
        foreach (array_slice(self::STAGE_TEXTURES, 1, preserve_keys: true) as $age => $texture) {
            $permutations[] = BlockPermutation::when(BlockStateCondition::equals(self::AGE_PROPERTY, $age))
                ->withMaterialInstances([
                    self::MATERIAL => BlockMaterialInstance::alphaTestSingleSided($texture),
                ]);
        }

        return $palette->withPermutations(...$permutations);
    }
}
