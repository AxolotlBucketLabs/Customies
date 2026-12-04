<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\NetherWartBlock;

use AxolotlBucketLabs\Customies\Block\AgeableBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\AgeableBlockState;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\BlockPermutation;
use AxolotlBucketLabs\Customies\Block\BlockStateCondition;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\NetherWartPlant;
use pocketmine\inventory\CreativeCategory;

final class ExampleContent
{
    public const BLOCK_ID = "netherwartblock:nether_wart";
    public const AGE_PROPERTY = "netherwartblock:age";
    public const TEXTURE = "netherwartblock:nether_wart";
    public const GEOMETRY_AGE_0 = "geometry.netherwartblock.nether_wart.age_0";

    private const GEOMETRY_PREFIX = "geometry.netherwartblock.nether_wart";

    public static function register(BlockRegistry $blocks): void
    {
        $palette = BlockPalette::fullCube(self::TEXTURE)
            ->withCustomGeometry(self::GEOMETRY_AGE_0);
        $permutations = [];
        for ($age = 1; $age <= NetherWartPlant::MAX_AGE; ++$age) {
            $permutations[] = BlockPermutation::when(BlockStateCondition::equals(self::AGE_PROPERTY, $age))
                ->withCustomGeometry(self::geometryIdentifier($age));
        }
        $palette = $palette->withPermutations(...$permutations);

        $blocks->register(AgeableBlockDefinitionFactory::create(
            identifier: self::BLOCK_ID,
            agePropertyName: self::AGE_PROPERTY,
            maxAge: NetherWartPlant::MAX_AGE,
            className: CustomNetherWart::class,
            factory: static fn(int $typeId): CustomNetherWart => new CustomNetherWart(new BlockIdentifier($typeId)),
            palette: $palette,
            clientStateOrder: AgeableBlockState::all(NetherWartPlant::MAX_AGE),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::NATURE),
        ));
    }

    private static function geometryIdentifier(int $age): string
    {
        return self::GEOMETRY_PREFIX . ".age_" . $age;
    }
}
