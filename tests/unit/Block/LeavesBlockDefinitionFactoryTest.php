<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\LeavesBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\LeavesBlockState;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Leaves;
use pocketmine\block\utils\LeavesType;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\nbt\tag\ByteTag;

final class LeavesBlockDefinitionFactoryTest extends TestCase
{
    public function testAllProvidesEveryPersistentAndUpdateCombination(): void
    {
        self::assertSame(
            [[false, false], [false, true], [true, false], [true, true]],
            array_map(static fn(LeavesBlockState $state): array => [$state->persistent, $state->update], LeavesBlockState::all()),
        );
    }

    public function testMapsNativeDecayStateAndPreservesClientOrder(): void
    {
        $clientStateOrder = array_reverse(LeavesBlockState::all());
        $definition = $this->createDefinition($clientStateOrder);
        $registeredOrder = $definition->clientStateOrder ?? throw new LogicException("Leaves factory did not define client state order");

        self::assertCount(4, $registeredOrder);
        self::assertSame(1, $registeredOrder[0]->getStates()["test:leaves_persistent"]->getValue());
        self::assertSame(1, $registeredOrder[0]->getStates()["test:leaves_update"]->getValue());

        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);

        $leaves = (new Leaves(new BlockIdentifier(5103), "Factory Test Leaves", new BlockTypeInfo(new BlockBreakInfo(1.0)), LeavesType::OAK))
            ->setNoDecay(true)
            ->setCheckDecay(false);
        $serialized = $serializeState($leaves);
        $persistent = $serialized->getStates()["test:leaves_persistent"] ?? null;
        $update = $serialized->getStates()["test:leaves_update"] ?? null;

        self::assertInstanceOf(ByteTag::class, $persistent);
        self::assertInstanceOf(ByteTag::class, $update);
        self::assertSame(1, $persistent->getValue());
        self::assertSame(0, $update->getValue());

        $restored = $deserializeState(5103, new BlockStateReader($serialized));
        self::assertInstanceOf(Leaves::class, $restored);
        self::assertTrue($restored->isNoDecay());
        self::assertFalse($restored->isCheckDecay());
    }

    public function testRejectsIncompleteClientStateOrder(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition([new LeavesBlockState(false, false)]);
    }

    public function testRejectsDuplicateClientState(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition([
            new LeavesBlockState(false, false),
            new LeavesBlockState(false, true),
            new LeavesBlockState(true, false),
            new LeavesBlockState(true, false),
        ]);
    }

    /**
     * @param list<LeavesBlockState> $clientStateOrder
     * @return BlockDefinition<Leaves>
     */
    private function createDefinition(array $clientStateOrder): BlockDefinition
    {
        return LeavesBlockDefinitionFactory::create(
            identifier: "test:leaves",
            persistentPropertyName: "test:leaves_persistent",
            updatePropertyName: "test:leaves_update",
            className: Leaves::class,
            factory: static fn(int $typeId): Leaves => new Leaves(
                new BlockIdentifier($typeId),
                "Factory Test Leaves",
                new BlockTypeInfo(new BlockBreakInfo(1.0)),
                LeavesType::OAK,
            ),
            palette: BlockPalette::fullCube("test:leaves"),
            clientStateOrder: $clientStateOrder,
        );
    }
}
