<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\CropBlockDefinitionFactory;
use LogicException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Crops;
use pocketmine\block\Wheat;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\nbt\tag\IntTag;

final class CropBlockDefinitionFactoryTest extends TestCase
{
    private const AGE_PROPERTY = "test:crop_age";

    public function testUsesNamespacedAgeStateAndCompleteCropAgeOrder(): void
    {
        $identifier = "test:custom_wheat";
        $definition = CropBlockDefinitionFactory::create(
            identifier: $identifier,
            agePropertyName: self::AGE_PROPERTY,
            className: Wheat::class,
            factory: static fn(int $typeId): Wheat => new Wheat(
                new BlockIdentifier($typeId),
                "Test Wheat",
                new BlockTypeInfo(new BlockBreakInfo(1.0)),
            ),
            palette: BlockPalette::fullCube($identifier),
        );

        $stateOrder = $definition->clientStateOrder ?? throw new LogicException("Crop factory did not define client state order");
        self::assertCount(Crops::MAX_AGE + 1, $stateOrder);
        self::assertSame(range(0, Crops::MAX_AGE), array_map(
            static function (BlockStateData $state): int {
                $growth = $state->getStates()[self::AGE_PROPERTY] ?? null;
                return $growth instanceof IntTag ? $growth->getValue() : -1;
            },
            $stateOrder,
        ));

        $serializeState = $definition->serializeState ?? throw new LogicException("Crop factory did not define a state serializer");
        $crop = (new Wheat(
            new BlockIdentifier(5300),
            "Test Wheat",
            new BlockTypeInfo(new BlockBreakInfo(1.0)),
        ))->setAge(4);
        $growth = $serializeState($crop)->getStates()[self::AGE_PROPERTY];

        self::assertInstanceOf(IntTag::class, $growth);
        self::assertSame(4, $growth->getValue());
    }
}
