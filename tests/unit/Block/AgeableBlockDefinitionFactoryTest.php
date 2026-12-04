<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Block\AgeableBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\AgeableBlockState;
use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Wheat;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\nbt\tag\IntTag;

final class AgeableBlockDefinitionFactoryTest extends TestCase
{
    public function testAllProvidesEveryAgeFromZeroThroughMaximum(): void
    {
        self::assertSame([0, 1, 2, 3], array_map(
            static fn(AgeableBlockState $state): int => $state->age,
            AgeableBlockState::all(3),
        ));
    }

    public function testMapsNativeAgeAndPreservesClientOrder(): void
    {
        $clientStateOrder = array_reverse(AgeableBlockState::all(7));
        $definition = $this->createDefinition($clientStateOrder);
        $registeredClientStateOrder = $definition->clientStateOrder ?? throw new LogicException("Ageable factory did not define client state order");

        self::assertCount(8, $registeredClientStateOrder);
        self::assertSame(7, $registeredClientStateOrder[0]->getStates()["test:wheat_growth"]->getValue());

        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);

        $wheat = (new AgeableFactoryTestBlock(new BlockIdentifier(5100)))->setAge(5);
        $serialized = $serializeState($wheat);
        $ageTag = $serialized->getStates()["test:wheat_growth"] ?? null;
        self::assertInstanceOf(IntTag::class, $ageTag);
        self::assertSame(5, $ageTag->getValue());

        $restored = $deserializeState(5100, new BlockStateReader($serialized));
        self::assertInstanceOf(AgeableFactoryTestBlock::class, $restored);
        self::assertSame(5, $restored->getAge());
    }

    public function testRejectsAnIncompleteClientStateOrder(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition([new AgeableBlockState(0)]);
    }

    public function testRejectsDuplicateClientAges(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition([
            new AgeableBlockState(0),
            new AgeableBlockState(1),
            new AgeableBlockState(1),
            new AgeableBlockState(3),
            new AgeableBlockState(4),
            new AgeableBlockState(5),
            new AgeableBlockState(6),
            new AgeableBlockState(7),
        ]);
    }

    public function testRejectsNegativeAge(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new AgeableBlockState(-1);
    }

    public function testRejectsMaximumAgeThatDoesNotMatchBlockBehavior(): void
    {
        $definition = AgeableBlockDefinitionFactory::create(
            identifier: "test:mismatched_ageable_wheat",
            agePropertyName: "test:wheat_growth",
            maxAge: 7,
            className: MismatchedAgeableFactoryTestBlock::class,
            factory: static fn(int $typeId): MismatchedAgeableFactoryTestBlock => new MismatchedAgeableFactoryTestBlock(new BlockIdentifier($typeId)),
            palette: BlockPalette::fullCube("test:mismatched_ageable_wheat"),
            clientStateOrder: AgeableBlockState::all(7),
        );
        $serializeState = $definition->serializeState ?? throw new LogicException("Ageable factory did not define a state serializer");

        try {
            $serializeState(new MismatchedAgeableFactoryTestBlock(new BlockIdentifier(5101)));
            self::fail("Expected mismatched native maximum age to be rejected");
        } catch (InvalidArgumentException $exception) {
            self::assertSame("Configured maximum age 7 does not match block maximum age 6", $exception->getMessage());
        }
    }

    /**
     * @param list<AgeableBlockState> $clientStateOrder
     * @return BlockDefinition<AgeableFactoryTestBlock>
     */
    private function createDefinition(array $clientStateOrder): BlockDefinition
    {
        return AgeableBlockDefinitionFactory::create(
            identifier: "test:ageable_wheat",
            agePropertyName: "test:wheat_growth",
            maxAge: 7,
            className: AgeableFactoryTestBlock::class,
            factory: static fn(int $typeId): AgeableFactoryTestBlock => new AgeableFactoryTestBlock(new BlockIdentifier($typeId)),
            palette: BlockPalette::fullCube("test:ageable_wheat"),
            clientStateOrder: $clientStateOrder,
        );
    }
}

class AgeableFactoryTestBlock extends Wheat
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Factory Test", new BlockTypeInfo(new BlockBreakInfo(1.0)));
    }
}

final class MismatchedAgeableFactoryTestBlock extends AgeableFactoryTestBlock
{
    public function getMaxAge(): int
    {
        return 6;
    }
}
