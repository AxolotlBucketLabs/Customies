<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\FenceBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\FenceBlockState;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Fence;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\math\Facing;
use pocketmine\nbt\tag\ByteTag;

final class FenceBlockDefinitionFactoryTest extends TestCase
{
    public function testMapsNativeFenceConnectionsAndPreservesClientOrder(): void
    {
        $clientStateOrder = array_reverse(FenceBlockState::all());
        $definition = $this->createDefinition($clientStateOrder);
        $registeredClientStateOrder = $definition->clientStateOrder ?? throw new LogicException("Fence factory did not define client state order");

        self::assertCount(16, $registeredClientStateOrder);
        self::assertSame(
            $this->stateValuesForCombination($clientStateOrder[0]),
            $this->stateValues($registeredClientStateOrder[0]),
        );

        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);

        $block = new FenceFactoryTestBlock(new BlockIdentifier(4400));
        $block->setConnectedAt(Facing::NORTH, true);
        $block->setConnectedAt(Facing::SOUTH, true);
        $serialized = $serializeState($block);

        self::assertSame([
            "test:fence_north" => 1,
            "test:fence_east" => 0,
            "test:fence_south" => 1,
            "test:fence_west" => 0,
        ], $this->stateValues($serialized));

        $restored = $deserializeState(4400, new BlockStateReader($serialized));
        self::assertInstanceOf(FenceFactoryTestBlock::class, $restored);
        self::assertTrue($restored->isConnectedAt(Facing::NORTH));
        self::assertFalse($restored->isConnectedAt(Facing::EAST));
        self::assertTrue($restored->isConnectedAt(Facing::SOUTH));
        self::assertFalse($restored->isConnectedAt(Facing::WEST));
    }

    public function testAllProvidesEveryConnectionCombinationInStableOrder(): void
    {
        $states = FenceBlockState::all();

        self::assertCount(16, $states);
        self::assertSame([false, false, false, false], [$states[0]->north, $states[0]->east, $states[0]->south, $states[0]->west]);
        self::assertSame([false, false, false, true], [$states[1]->north, $states[1]->east, $states[1]->south, $states[1]->west]);
        self::assertSame([true, false, false, false], [$states[8]->north, $states[8]->east, $states[8]->south, $states[8]->west]);
        self::assertSame([true, true, true, true], [$states[15]->north, $states[15]->east, $states[15]->south, $states[15]->west]);
    }

    public function testRequiresEveryFenceStateExactlyOnce(): void
    {
        $states = FenceBlockState::all();
        $states[1] = $states[0];

        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition(array_values($states));
    }

    public function testRejectsAnEmptyClientStateOrder(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition([]);
    }

    /**
     * @param list<FenceBlockState> $clientStateOrder
     * @return BlockDefinition<FenceFactoryTestBlock>
     */
    private function createDefinition(array $clientStateOrder): BlockDefinition
    {
        return FenceBlockDefinitionFactory::create(
            identifier: "test:fence",
            northPropertyName: "test:fence_north",
            eastPropertyName: "test:fence_east",
            southPropertyName: "test:fence_south",
            westPropertyName: "test:fence_west",
            className: FenceFactoryTestBlock::class,
            factory: static fn(int $typeId): FenceFactoryTestBlock => new FenceFactoryTestBlock(new BlockIdentifier($typeId)),
            palette: BlockPalette::fullCube("test:fence"),
            clientStateOrder: $clientStateOrder,
        );
    }

    /** @return array<string, int> */
    private function stateValues(BlockStateData $state): array
    {
        $values = [];
        foreach ($state->getStates() as $name => $tag) {
            if (!$tag instanceof ByteTag) {
                throw new LogicException("Unexpected fence state tag type");
            }
            $values[$name] = $tag->getValue();
        }
        return $values;
    }

    /** @return array<string, int> */
    private function stateValuesForCombination(FenceBlockState $state): array
    {
        return [
            "test:fence_north" => $state->north ? 1 : 0,
            "test:fence_east" => $state->east ? 1 : 0,
            "test:fence_south" => $state->south ? 1 : 0,
            "test:fence_west" => $state->west ? 1 : 0,
        ];
    }
}

final class FenceFactoryTestBlock extends Fence
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Factory Test", new BlockTypeInfo(new BlockBreakInfo(1.0)));
    }
}
