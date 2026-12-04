<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests;

use AxolotlBucketLabs\Customies\CameraComponent;
use AxolotlBucketLabs\Customies\ItemComponentId;
use AxolotlBucketLabs\Customies\ItemComponents;
use AxolotlBucketLabs\Customies\ItemDataKey;
use AxolotlBucketLabs\Customies\LegacyItemComponents;
use AxolotlBucketLabs\Customies\SeedPlantingFace;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\FloatTag;
use pocketmine\nbt\tag\StringTag;

final class LegacyItemComponentsTest extends TestCase
{
    public function testBuildsCapturedLegacyBlockCameraAndSeedComponents(): void
    {
        $data = LegacyItemComponents::create()
            ->blockReference("minecraft:camera")
            ->camera(new CameraComponent(
                blackBarsDuration: 0.2,
                blackBarsScreenRatio: 0.08,
                pictureDuration: 1.0,
                shutterDuration: 0.2,
                shutterScreenRatio: 0.5,
                slideAwayDuration: 0.2,
            ))
            ->seed(
                cropResult: "minecraft:beetroot",
                plantAt: ["minecraft:farmland"],
                plantAtFace: SeedPlantingFace::UP,
                plantAtAnySolidSurface: false,
            )
            ->toNetworkData();
        $components = $data->getCompoundTag(ItemDataKey::COMPONENTS);

        self::assertNotNull($components);
        $block = $components->getTag(ItemComponentId::BLOCK);
        self::assertInstanceOf(StringTag::class, $block);
        self::assertSame("minecraft:camera", $block->getValue());

        $camera = $components->getCompoundTag(ItemComponentId::CAMERA);
        self::assertNotNull($camera);
        foreach ([
            ItemDataKey::BLACK_BARS_DURATION => 0.2,
            ItemDataKey::BLACK_BARS_SCREEN_RATIO => 0.08,
            ItemDataKey::PICTURE_DURATION => 1.0,
            ItemDataKey::SHUTTER_DURATION => 0.2,
            ItemDataKey::SHUTTER_SCREEN_RATIO => 0.5,
            ItemDataKey::SLIDE_AWAY_DURATION => 0.2,
        ] as $key => $value) {
            $field = $camera->getTag($key);
            self::assertInstanceOf(FloatTag::class, $field);
            self::assertSame($value, $field->getValue());
        }

        $seed = $components->getCompoundTag(ItemComponentId::SEED);
        self::assertNotNull($seed);
        self::assertSame("minecraft:beetroot", $seed->getString(ItemDataKey::CROP_RESULT));
        $plantAt = $seed->getListTag(ItemDataKey::PLANT_AT, StringTag::class);
        self::assertNotNull($plantAt);
        self::assertSame(["minecraft:farmland"], array_map(
            static fn(StringTag $block): string => $block->getValue(),
            $plantAt->getValue(),
        ));
        self::assertSame(0, $seed->getByte(ItemDataKey::PLANT_AT_ANY_SOLID_SURFACE));
        self::assertSame(SeedPlantingFace::UP, $seed->getString(ItemDataKey::PLANT_AT_FACE));
    }

    public function testLegacyAndDataDrivenSeedHelpersShareTheCapturedNbtShape(): void
    {
        $legacySeed = LegacyItemComponents::create()
            ->seed("minecraft:carrots", ["minecraft:farmland"])
            ->toNetworkData()
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::SEED);
        $dataDrivenSeed = ItemComponents::create()
            ->seed("minecraft:carrots", ["minecraft:farmland"])
            ->toItemData("test:carrot_seed", 45)
            ->getCompoundTag(ItemDataKey::COMPONENTS)
            ?->getCompoundTag(ItemComponentId::SEED);

        self::assertNotNull($legacySeed);
        self::assertNotNull($dataDrivenSeed);
        self::assertTrue($legacySeed->equals($dataDrivenSeed));
    }

    public function testLegacyBlockReferenceRejectsInvalidIdentifiers(): void
    {
        $this->expectException(InvalidArgumentException::class);
        LegacyItemComponents::create()->blockReference("camera block");
    }

    public function testLegacySeedRejectsInvalidPlantAtValues(): void
    {
        $this->expectException(InvalidArgumentException::class);
        LegacyItemComponents::create()->seed("minecraft:beetroot", ["invalid block id"]);
    }
}
