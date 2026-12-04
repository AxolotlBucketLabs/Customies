<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\SlabBlockDefinitionFactory;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Slab;
use pocketmine\block\utils\SlabType;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\nbt\tag\StringTag;

final class SlabBlockDefinitionFactoryTest extends TestCase
{
    public function testMapsNativeSlabStatesAndPreservesClientOrder(): void
    {
        $definition = $this->createDefinition([
            SlabType::TOP,
            SlabType::BOTTOM,
            SlabType::DOUBLE,
        ]);

        $clientOrder = array_map(
            static fn(BlockStateData $state): ?string => $state->getState("test:slab_type") instanceof StringTag
                ? $state->getState("test:slab_type")->getValue()
                : null,
            $definition->clientStateOrder ?? [],
        );
        self::assertSame([
            SlabBlockDefinitionFactory::TOP,
            SlabBlockDefinitionFactory::BOTTOM,
            SlabBlockDefinitionFactory::DOUBLE,
        ], $clientOrder);

        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);

        foreach ([SlabType::BOTTOM, SlabType::TOP, SlabType::DOUBLE] as $slabType) {
            $block = (new SlabFactoryTestBlock(new BlockIdentifier(4200)))->setSlabType($slabType);
            $serialized = $serializeState($block);
            $value = $serialized->getState("test:slab_type");
            self::assertInstanceOf(StringTag::class, $value);
            self::assertSame($this->stateValue($slabType), $value->getValue());

            $restored = $deserializeState(4200, new BlockStateReader($serialized));
            self::assertInstanceOf(SlabFactoryTestBlock::class, $restored);
            self::assertSame($slabType, $restored->getSlabType());
        }
    }

    public function testRequiresEverySlabStateExactlyOnce(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition([SlabType::BOTTOM, SlabType::BOTTOM, SlabType::DOUBLE]);
    }

    public function testRejectsAnEmptyClientStateOrder(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition([]);
    }

    /**
     * @param list<SlabType> $clientStateOrder
     * @return BlockDefinition<SlabFactoryTestBlock>
     */
    private function createDefinition(array $clientStateOrder): BlockDefinition
    {
        return SlabBlockDefinitionFactory::create(
            identifier: "test:slab",
            statePropertyName: "test:slab_type",
            className: SlabFactoryTestBlock::class,
            factory: static fn(int $typeId): SlabFactoryTestBlock => new SlabFactoryTestBlock(new BlockIdentifier($typeId)),
            palette: BlockPalette::fullCube("test:slab"),
            clientStateOrder: $clientStateOrder,
        );
    }

    private function stateValue(SlabType $slabType): string
    {
        return match ($slabType) {
            SlabType::BOTTOM => SlabBlockDefinitionFactory::BOTTOM,
            SlabType::TOP => SlabBlockDefinitionFactory::TOP,
            SlabType::DOUBLE => SlabBlockDefinitionFactory::DOUBLE,
        };
    }
}

final class SlabFactoryTestBlock extends Slab
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Factory Test", new BlockTypeInfo(new BlockBreakInfo(1.0)));
    }
}
