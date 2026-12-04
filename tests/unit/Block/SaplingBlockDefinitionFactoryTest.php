<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\SaplingBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\SaplingBlockState;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Sapling;
use pocketmine\block\utils\SaplingType;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\nbt\tag\ByteTag;

final class SaplingBlockDefinitionFactoryTest extends TestCase
{
    public function testMapsNativeReadyStateAndPreservesClientOrder(): void
    {
        $clientStateOrder = array_reverse(SaplingBlockState::all());
        $definition = $this->createDefinition($clientStateOrder);
        $registeredClientStateOrder = $definition->clientStateOrder ?? throw new LogicException("Sapling factory did not define client state order");

        self::assertCount(2, $registeredClientStateOrder);
        self::assertSame(
            ["test:sapling_ready" => $clientStateOrder[0]->ready ? 1 : 0],
            $this->stateValues($registeredClientStateOrder[0]),
        );

        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);

        $sapling = (new SaplingFactoryTestBlock(new BlockIdentifier(5500)))->setReady(true);
        $serialized = $serializeState($sapling);

        self::assertSame(["test:sapling_ready" => 1], $this->stateValues($serialized));

        $restored = $deserializeState(5500, new BlockStateReader($serialized));
        self::assertInstanceOf(SaplingFactoryTestBlock::class, $restored);
        self::assertTrue($restored->isReady());
    }

    public function testAllContainsUnreadyThenReadyState(): void
    {
        self::assertSame([false, true], array_map(
            static fn(SaplingBlockState $state): bool => $state->ready,
            SaplingBlockState::all(),
        ));
    }

    public function testRejectsIncompleteClientStateOrder(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition([new SaplingBlockState(false)]);
    }

    public function testRejectsDuplicateClientState(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition([new SaplingBlockState(false), new SaplingBlockState(false)]);
    }

    /**
     * @param list<SaplingBlockState> $clientStateOrder
     * @return BlockDefinition<SaplingFactoryTestBlock>
     */
    private function createDefinition(array $clientStateOrder): BlockDefinition
    {
        return SaplingBlockDefinitionFactory::create(
            identifier: "test:sapling",
            readyPropertyName: "test:sapling_ready",
            className: SaplingFactoryTestBlock::class,
            factory: static fn(int $typeId): SaplingFactoryTestBlock => new SaplingFactoryTestBlock(new BlockIdentifier($typeId)),
            palette: BlockPalette::fullCube("test:sapling"),
            clientStateOrder: $clientStateOrder,
        );
    }

    /** @return array<string, int> */
    private function stateValues(BlockStateData $state): array
    {
        $values = [];
        foreach ($state->getStates() as $name => $tag) {
            if (!$tag instanceof ByteTag) {
                throw new LogicException("Sapling ready state must use a byte tag");
            }
            $values[$name] = $tag->getValue();
        }
        return $values;
    }
}

final class SaplingFactoryTestBlock extends Sapling
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct(
            $identifier,
            "Factory Test",
            new BlockTypeInfo(new BlockBreakInfo(1.0)),
            SaplingType::OAK,
        );
    }
}
