<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\WallBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\WallBlockState;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Wall;
use pocketmine\block\utils\WallConnectionType;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\math\Facing;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\StringTag;

final class WallBlockDefinitionFactoryTest extends TestCase
{
    public function testMapsNativeWallStatesAndPreservesClientOrder(): void
    {
        $clientStateOrder = array_reverse(WallBlockState::all());
        $definition = $this->createDefinition($clientStateOrder);
        $registeredClientStateOrder = $definition->clientStateOrder ?? throw new LogicException("Wall factory did not define client state order");

        self::assertCount(162, $registeredClientStateOrder);
        self::assertSame(
            [
                "test:wall_post" => 1,
                "test:wall_north" => WallBlockDefinitionFactory::CONNECTION_TALL,
                "test:wall_south" => WallBlockDefinitionFactory::CONNECTION_TALL,
                "test:wall_west" => WallBlockDefinitionFactory::CONNECTION_TALL,
                "test:wall_east" => WallBlockDefinitionFactory::CONNECTION_TALL,
            ],
            $this->stateValues($registeredClientStateOrder[0]),
        );

        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);

        $wall = (new WallFactoryTestBlock(new BlockIdentifier(5600)))
            ->setPost(true)
            ->setConnection(Facing::NORTH, WallConnectionType::SHORT)
            ->setConnection(Facing::EAST, WallConnectionType::TALL);
        $serialized = $serializeState($wall);

        self::assertSame([
            "test:wall_post" => 1,
            "test:wall_north" => WallBlockDefinitionFactory::CONNECTION_SHORT,
            "test:wall_south" => WallBlockDefinitionFactory::CONNECTION_NONE,
            "test:wall_west" => WallBlockDefinitionFactory::CONNECTION_NONE,
            "test:wall_east" => WallBlockDefinitionFactory::CONNECTION_TALL,
        ], $this->stateValues($serialized));

        $restored = $deserializeState(5600, new BlockStateReader($serialized));
        self::assertInstanceOf(WallFactoryTestBlock::class, $restored);
        self::assertTrue($restored->isPost());
        self::assertSame(WallConnectionType::SHORT, $restored->getConnection(Facing::NORTH));
        self::assertNull($restored->getConnection(Facing::SOUTH));
        self::assertNull($restored->getConnection(Facing::WEST));
        self::assertSame(WallConnectionType::TALL, $restored->getConnection(Facing::EAST));
    }

    public function testAllContainsEveryPostAndConnectionCombination(): void
    {
        $states = WallBlockState::all();
        self::assertCount(162, $states);
        self::assertSame([false, null, null, null, null], [
            $states[0]->post,
            $states[0]->north,
            $states[0]->south,
            $states[0]->west,
            $states[0]->east,
        ]);
        self::assertSame([true, WallConnectionType::TALL, WallConnectionType::TALL, WallConnectionType::TALL, WallConnectionType::TALL], [
            $states[161]->post,
            $states[161]->north,
            $states[161]->south,
            $states[161]->west,
            $states[161]->east,
        ]);
    }

    public function testRejectsIncompleteClientStateOrder(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition([new WallBlockState(false, null, null, null, null)]);
    }

    public function testRejectsDuplicateClientState(): void
    {
        $states = WallBlockState::all();
        $states[1] = $states[0];
        $states = array_values($states);

        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition($states);
    }

    /**
     * @param list<WallBlockState> $clientStateOrder
     * @return BlockDefinition<WallFactoryTestBlock>
     */
    private function createDefinition(array $clientStateOrder): BlockDefinition
    {
        return WallBlockDefinitionFactory::create(
            identifier: "test:wall",
            postPropertyName: "test:wall_post",
            northConnectionPropertyName: "test:wall_north",
            southConnectionPropertyName: "test:wall_south",
            westConnectionPropertyName: "test:wall_west",
            eastConnectionPropertyName: "test:wall_east",
            className: WallFactoryTestBlock::class,
            factory: static fn(int $typeId): WallFactoryTestBlock => new WallFactoryTestBlock(new BlockIdentifier($typeId)),
            palette: BlockPalette::fullCube("test:wall"),
            clientStateOrder: $clientStateOrder,
        );
    }

    /** @return array<string, int|string> */
    private function stateValues(BlockStateData $state): array
    {
        $values = [];
        foreach ($state->getStates() as $name => $tag) {
            $values[$name] = match (true) {
                $tag instanceof ByteTag => $tag->getValue(),
                $tag instanceof StringTag => $tag->getValue(),
                default => throw new LogicException("Unexpected wall state tag type"),
            };
        }
        return $values;
    }
}

final class WallFactoryTestBlock extends Wall
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Factory Test", new BlockTypeInfo(new BlockBreakInfo(1.0)));
    }
}
