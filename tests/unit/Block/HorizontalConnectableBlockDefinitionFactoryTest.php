<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\HorizontalConnectableBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\HorizontalConnectionBlockState;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\GlassPane;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\math\Facing;
use pocketmine\nbt\tag\ByteTag;

final class HorizontalConnectableBlockDefinitionFactoryTest extends TestCase
{
    public function testMapsNativeConnectionsAndPreservesClientOrder(): void
    {
        $clientStateOrder = array_reverse(HorizontalConnectionBlockState::all());
        $definition = $this->createDefinition($clientStateOrder);
        $registeredClientStateOrder = $definition->clientStateOrder ?? throw new LogicException("Connection factory did not define client state order");

        self::assertCount(16, $registeredClientStateOrder);
        self::assertSame(
            [
                "test:pane_north" => 1,
                "test:pane_east" => 1,
                "test:pane_south" => 1,
                "test:pane_west" => 1,
            ],
            $this->stateValues($registeredClientStateOrder[0]),
        );

        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);

        $pane = new HorizontalConnectableFactoryTestBlock(new BlockIdentifier(4900));
        $pane->setConnectedAt(Facing::NORTH, true);
        $pane->setConnectedAt(Facing::EAST, true);
        $serialized = $serializeState($pane);

        self::assertSame([
            "test:pane_north" => 1,
            "test:pane_east" => 1,
            "test:pane_south" => 0,
            "test:pane_west" => 0,
        ], $this->stateValues($serialized));

        $restored = $deserializeState(4900, new BlockStateReader($serialized));
        self::assertInstanceOf(HorizontalConnectableFactoryTestBlock::class, $restored);
        self::assertTrue($restored->isConnectedAt(Facing::NORTH));
        self::assertTrue($restored->isConnectedAt(Facing::EAST));
        self::assertFalse($restored->isConnectedAt(Facing::SOUTH));
        self::assertFalse($restored->isConnectedAt(Facing::WEST));
    }

    public function testAllProvidesEveryConnectionCombinationInStableOrder(): void
    {
        $states = HorizontalConnectionBlockState::all();

        self::assertCount(16, $states);
        self::assertSame([false, false, false, false], [$states[0]->north, $states[0]->east, $states[0]->south, $states[0]->west]);
        self::assertSame([false, false, false, true], [$states[1]->north, $states[1]->east, $states[1]->south, $states[1]->west]);
        self::assertSame([true, false, false, false], [$states[8]->north, $states[8]->east, $states[8]->south, $states[8]->west]);
        self::assertSame([true, true, true, true], [$states[15]->north, $states[15]->east, $states[15]->south, $states[15]->west]);
    }

    public function testRequiresEveryConnectionStateExactlyOnce(): void
    {
        $states = HorizontalConnectionBlockState::all();
        $states[1] = $states[0];

        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition(array_values($states));
    }

    /**
     * @param list<HorizontalConnectionBlockState> $clientStateOrder
     * @return BlockDefinition<HorizontalConnectableFactoryTestBlock>
     */
    private function createDefinition(array $clientStateOrder): BlockDefinition
    {
        return HorizontalConnectableBlockDefinitionFactory::create(
            identifier: "test:pane",
            northPropertyName: "test:pane_north",
            eastPropertyName: "test:pane_east",
            southPropertyName: "test:pane_south",
            westPropertyName: "test:pane_west",
            className: HorizontalConnectableFactoryTestBlock::class,
            factory: static fn(int $typeId): HorizontalConnectableFactoryTestBlock => new HorizontalConnectableFactoryTestBlock(new BlockIdentifier($typeId)),
            palette: BlockPalette::fullCube("test:pane"),
            clientStateOrder: $clientStateOrder,
        );
    }

    /** @return array<string, int> */
    private function stateValues(BlockStateData $state): array
    {
        $values = [];
        foreach ($state->getStates() as $name => $tag) {
            if (!$tag instanceof ByteTag) {
                throw new LogicException("Unexpected horizontal connection state tag type");
            }
            $values[$name] = $tag->getValue();
        }
        return $values;
    }
}

final class HorizontalConnectableFactoryTestBlock extends GlassPane
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Factory Test", new BlockTypeInfo(new BlockBreakInfo(1.0)));
    }
}
