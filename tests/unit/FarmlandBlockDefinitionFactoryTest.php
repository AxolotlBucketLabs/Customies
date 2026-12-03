<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests;

use AxolotlBucketLabs\Customies\BlockDefinition;
use AxolotlBucketLabs\Customies\BlockPalette;
use AxolotlBucketLabs\Customies\FarmlandBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\FarmlandBlockState;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Farmland;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\nbt\tag\IntTag;

final class FarmlandBlockDefinitionFactoryTest extends TestCase
{
    public function testMapsWetnessAsAnIntegerAndPreservesClientOrder(): void
    {
        $clientStateOrder = array_reverse(FarmlandBlockState::all());
        $definition = $this->createDefinition($clientStateOrder);
        $registeredClientStateOrder = $definition->clientStateOrder ?? throw new LogicException("Farmland factory did not define client state order");

        self::assertCount(8, $registeredClientStateOrder);
        self::assertSame(7, $registeredClientStateOrder[0]->getStates()["test:farmland_moisture"]->getValue());

        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);

        $farmland = (new FarmlandFactoryTestBlock(new BlockIdentifier(5400)))->setWetness(5);
        $serialized = $serializeState($farmland);
        $wetnessTag = $serialized->getStates()["test:farmland_moisture"] ?? null;
        self::assertInstanceOf(IntTag::class, $wetnessTag);
        self::assertSame(5, $wetnessTag->getValue());

        $restored = $deserializeState(5400, new BlockStateReader($serialized));
        self::assertInstanceOf(FarmlandFactoryTestBlock::class, $restored);
        self::assertSame(5, $restored->getWetness());
    }

    public function testAllProvidesEveryWetnessLevel(): void
    {
        self::assertSame([0, 1, 2, 3, 4, 5, 6, 7], array_map(
            static fn(FarmlandBlockState $state): int => $state->wetness,
            FarmlandBlockState::all(),
        ));
    }

    public function testRejectsIncompleteClientStateOrder(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition([new FarmlandBlockState(0)]);
    }

    public function testRejectsDuplicateClientWetness(): void
    {
        $states = FarmlandBlockState::all();
        $duplicatedStates = [];
        foreach ($states as $index => $state) {
            $duplicatedStates[] = $index === 1 ? $states[0] : $state;
        }

        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition($duplicatedStates);
    }

    public function testRejectsWetnessOutsideNativeRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new FarmlandBlockState(Farmland::MAX_WETNESS + 1);
    }

    /**
     * @param list<FarmlandBlockState> $clientStateOrder
     * @return BlockDefinition<FarmlandFactoryTestBlock>
     */
    private function createDefinition(array $clientStateOrder): BlockDefinition
    {
        return FarmlandBlockDefinitionFactory::create(
            identifier: "test:farmland",
            wetnessPropertyName: "test:farmland_moisture",
            className: FarmlandFactoryTestBlock::class,
            factory: static fn(int $typeId): FarmlandFactoryTestBlock => new FarmlandFactoryTestBlock(new BlockIdentifier($typeId)),
            palette: BlockPalette::fullCube("test:farmland"),
            clientStateOrder: $clientStateOrder,
        );
    }
}

final class FarmlandFactoryTestBlock extends Farmland
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Factory Test", new BlockTypeInfo(new BlockBreakInfo(1.0)));
    }
}
