<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\LightableBlock;

use AxolotlBucketLabs\Customies\BlockPalette;
use AxolotlBucketLabs\Customies\BlockStateSchema;
use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\registry\BlockRegistry;
use pocketmine\block\BlockIdentifier;
use pocketmine\inventory\CreativeCategory;

final class ExampleContent
{
    public const BLOCK_ID = "lightableblock:redstone_lamp";
    public const LIT_PROPERTY = "lightableblock:lit";

    public static function register(BlockRegistry $blocks): void
    {
        $blocks->register(BlockStateSchema::create(
            self::BLOCK_ID,
            LampBlock::class,
            static fn(int $typeId): LampBlock => new LampBlock(new BlockIdentifier($typeId)),
        )->lightable(self::LIT_PROPERTY)
            ->clientStateOrder([
                [self::LIT_PROPERTY => false],
                [self::LIT_PROPERTY => true],
            ])->definition(
                BlockPalette::fullCube("redstone_lamp"),
                new CreativeInventoryInfo(category: CreativeCategory::NATURE),
            ));
    }
}
