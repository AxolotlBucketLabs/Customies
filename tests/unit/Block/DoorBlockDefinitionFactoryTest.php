<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\DoorBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\DoorBlockState;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Door;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\math\Facing;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\StringTag;

final class DoorBlockDefinitionFactoryTest extends TestCase
{
    public function testMapsNativeDoorStatesAndPreservesClientOrder(): void
    {
        $clientStateOrder = array_reverse(DoorBlockState::all());
        $definition = $this->createDefinition($clientStateOrder);
        $registeredClientStateOrder = $definition->clientStateOrder ?? throw new LogicException("Door factory did not define client state order");

        self::assertCount(32, $registeredClientStateOrder);
        self::assertSame(
            $this->stateValuesForCombination($clientStateOrder[0]),
            $this->stateValues($registeredClientStateOrder[0]),
        );

        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);

        $door = (new DoorFactoryTestBlock(new BlockIdentifier(4600)))
            ->setFacing(Facing::SOUTH)
            ->setTop(true)
            ->setHingeRight(true)
            ->setOpen(true);
        $serialized = $serializeState($door);

        self::assertSame([
            "test:door_facing" => DoorBlockDefinitionFactory::FACING_SOUTH,
            "test:door_top" => 1,
            "test:door_hinge_right" => 1,
            "test:door_open" => 1,
        ], $this->stateValues($serialized));

        $restored = $deserializeState(4600, new BlockStateReader($serialized));
        self::assertInstanceOf(DoorFactoryTestBlock::class, $restored);
        self::assertSame(Facing::SOUTH, $restored->getFacing());
        self::assertTrue($restored->isTop());
        self::assertTrue($restored->isHingeRight());
        self::assertTrue($restored->isOpen());
    }

    public function testAllProvidesEveryDoorStateInStableOrder(): void
    {
        $states = DoorBlockState::all();

        self::assertCount(32, $states);
        self::assertSame([Facing::NORTH, false, false, false], [$states[0]->facing, $states[0]->top, $states[0]->hingeRight, $states[0]->open]);
        self::assertSame([Facing::NORTH, false, true, false], [$states[2]->facing, $states[2]->top, $states[2]->hingeRight, $states[2]->open]);
        self::assertSame([Facing::EAST, false, false, false], [$states[8]->facing, $states[8]->top, $states[8]->hingeRight, $states[8]->open]);
        self::assertSame([Facing::WEST, true, true, true], [$states[31]->facing, $states[31]->top, $states[31]->hingeRight, $states[31]->open]);
    }

    public function testRequiresEveryDoorStateExactlyOnce(): void
    {
        $states = DoorBlockState::all();
        $states[1] = $states[0];

        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition(array_values($states));
    }

    public function testRejectsNonHorizontalFacing(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new DoorBlockState(Facing::DOWN, false, false, false);
    }

    /**
     * @param list<DoorBlockState> $clientStateOrder
     * @return BlockDefinition<DoorFactoryTestBlock>
     */
    private function createDefinition(array $clientStateOrder): BlockDefinition
    {
        return DoorBlockDefinitionFactory::create(
            identifier: "test:door",
            facingPropertyName: "test:door_facing",
            topPropertyName: "test:door_top",
            hingeRightPropertyName: "test:door_hinge_right",
            openPropertyName: "test:door_open",
            className: DoorFactoryTestBlock::class,
            factory: static fn(int $typeId): DoorFactoryTestBlock => new DoorFactoryTestBlock(new BlockIdentifier($typeId)),
            palette: BlockPalette::fullCube("test:door"),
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
                default => throw new LogicException("Unexpected door state tag type"),
            };
        }
        return $values;
    }

    /** @return array<string, int|string> */
    private function stateValuesForCombination(DoorBlockState $state): array
    {
        return [
            "test:door_facing" => match ($state->facing) {
                Facing::NORTH => DoorBlockDefinitionFactory::FACING_NORTH,
                Facing::EAST => DoorBlockDefinitionFactory::FACING_EAST,
                Facing::SOUTH => DoorBlockDefinitionFactory::FACING_SOUTH,
                Facing::WEST => DoorBlockDefinitionFactory::FACING_WEST,
                default => throw new LogicException("Unexpected door facing"),
            },
            "test:door_top" => $state->top ? 1 : 0,
            "test:door_hinge_right" => $state->hingeRight ? 1 : 0,
            "test:door_open" => $state->open ? 1 : 0,
        ];
    }
}

final class DoorFactoryTestBlock extends Door
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Factory Test", new BlockTypeInfo(new BlockBreakInfo(1.0)));
    }
}
