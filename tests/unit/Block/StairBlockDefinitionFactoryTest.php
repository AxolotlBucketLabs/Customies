<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\StairBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\StairBlockState;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Stair;
use pocketmine\block\utils\StairShape;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\math\Facing;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\StringTag;

final class StairBlockDefinitionFactoryTest extends TestCase
{
    public function testMapsNativeStairStatesAndPreservesClientOrder(): void
    {
        $clientStateOrder = array_reverse(StairBlockState::all());
        $definition = $this->createDefinition($clientStateOrder);
        $registeredClientStateOrder = $definition->clientStateOrder ?? throw new LogicException("Stair factory did not define client state order");

        self::assertCount(40, $registeredClientStateOrder);
        self::assertSame(
            $this->stateValuesForCombination($clientStateOrder[0]),
            $this->stateValues($registeredClientStateOrder[0]),
        );

        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);

        $block = (new StairFactoryTestBlock(new BlockIdentifier(4300)))
            ->setFacing(Facing::WEST)
            ->setUpsideDown(true)
            ->setShape(StairShape::INNER_RIGHT);
        $serialized = $serializeState($block);

        self::assertSame([
            "test:stair_facing" => StairBlockDefinitionFactory::FACING_WEST,
            "test:stair_upside_down" => 1,
            "test:stair_corner" => StairBlockDefinitionFactory::CORNER_INNER_RIGHT,
        ], $this->stateValues($serialized));

        $restored = $deserializeState(4300, new BlockStateReader($serialized));
        self::assertInstanceOf(StairFactoryTestBlock::class, $restored);
        self::assertSame(Facing::WEST, $restored->getFacing());
        self::assertTrue($restored->isUpsideDown());
        self::assertSame(StairShape::INNER_RIGHT, $restored->getShape());
    }

    public function testAllProvidesEveryStairCombinationInStableOrder(): void
    {
        $states = StairBlockState::all();

        self::assertCount(40, $states);
        self::assertSame(Facing::NORTH, $states[0]->facing);
        self::assertFalse($states[0]->upsideDown);
        self::assertSame(StairShape::STRAIGHT, $states[0]->shape);
        self::assertSame(Facing::EAST, $states[10]->facing);
        self::assertTrue($states[5]->upsideDown);
        self::assertSame(StairShape::OUTER_RIGHT, $states[39]->shape);
    }

    public function testRequiresEveryStairStateExactlyOnce(): void
    {
        $states = StairBlockState::all();
        $states[1] = $states[0];

        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition(array_values($states));
    }

    public function testRejectsNonHorizontalFacing(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new StairBlockState(Facing::UP, false, StairShape::STRAIGHT);
    }

    public function testRejectsAnEmptyClientStateOrder(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition([]);
    }

    /**
     * @param list<StairBlockState> $clientStateOrder
     * @return BlockDefinition<StairFactoryTestBlock>
     */
    private function createDefinition(array $clientStateOrder): BlockDefinition
    {
        return StairBlockDefinitionFactory::create(
            identifier: "test:stair",
            facingPropertyName: "test:stair_facing",
            upsideDownPropertyName: "test:stair_upside_down",
            cornerPropertyName: "test:stair_corner",
            className: StairFactoryTestBlock::class,
            factory: static fn(int $typeId): StairFactoryTestBlock => new StairFactoryTestBlock(new BlockIdentifier($typeId)),
            palette: BlockPalette::fullCube("test:stair"),
            clientStateOrder: $clientStateOrder,
        );
    }

    /** @return array<string, int|string> */
    private function stateValues(BlockStateData $state): array
    {
        $values = [];
        foreach ($state->getStates() as $name => $tag) {
            $values[$name] = match (true) {
                $tag instanceof StringTag => $tag->getValue(),
                $tag instanceof ByteTag => $tag->getValue(),
                default => throw new LogicException("Unexpected stair state tag type"),
            };
        }
        return $values;
    }

    /** @return array<string, int|string> */
    private function stateValuesForCombination(StairBlockState $state): array
    {
        return [
            "test:stair_facing" => match ($state->facing) {
                Facing::NORTH => StairBlockDefinitionFactory::FACING_NORTH,
                Facing::EAST => StairBlockDefinitionFactory::FACING_EAST,
                Facing::SOUTH => StairBlockDefinitionFactory::FACING_SOUTH,
                Facing::WEST => StairBlockDefinitionFactory::FACING_WEST,
                default => throw new LogicException("Unexpected stair facing"),
            },
            "test:stair_upside_down" => $state->upsideDown ? 1 : 0,
            "test:stair_corner" => match ($state->shape) {
                StairShape::STRAIGHT => StairBlockDefinitionFactory::CORNER_NONE,
                StairShape::INNER_LEFT => StairBlockDefinitionFactory::CORNER_INNER_LEFT,
                StairShape::INNER_RIGHT => StairBlockDefinitionFactory::CORNER_INNER_RIGHT,
                StairShape::OUTER_LEFT => StairBlockDefinitionFactory::CORNER_OUTER_LEFT,
                StairShape::OUTER_RIGHT => StairBlockDefinitionFactory::CORNER_OUTER_RIGHT,
            },
        ];
    }
}

final class StairFactoryTestBlock extends Stair
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Factory Test", new BlockTypeInfo(new BlockBreakInfo(1.0)));
    }
}
