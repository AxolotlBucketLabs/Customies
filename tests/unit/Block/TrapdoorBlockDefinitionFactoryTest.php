<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\HorizontalFacingStateValue;
use AxolotlBucketLabs\Customies\Block\TrapdoorBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\TrapdoorBlockState;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Trapdoor;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\math\Facing;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\StringTag;

final class TrapdoorBlockDefinitionFactoryTest extends TestCase
{
    public function testMapsNativeTrapdoorStatesAndPreservesClientOrder(): void
    {
        $clientStateOrder = array_reverse(TrapdoorBlockState::all());
        $definition = $this->createDefinition($clientStateOrder);
        $registeredClientStateOrder = $definition->clientStateOrder ?? throw new LogicException("Trapdoor factory did not define client state order");

        self::assertCount(16, $registeredClientStateOrder);
        self::assertSame(
            $this->stateValuesForCombination($clientStateOrder[0]),
            $this->stateValues($registeredClientStateOrder[0]),
        );

        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);

        $trapdoor = (new TrapdoorFactoryTestBlock(new BlockIdentifier(4800)))
            ->setFacing(Facing::EAST)
            ->setTop(true)
            ->setOpen(true);
        $serialized = $serializeState($trapdoor);

        self::assertSame([
            "test:trapdoor_facing" => HorizontalFacingStateValue::EAST,
            "test:trapdoor_top" => 1,
            "test:trapdoor_open" => 1,
        ], $this->stateValues($serialized));

        $restored = $deserializeState(4800, new BlockStateReader($serialized));
        self::assertInstanceOf(TrapdoorFactoryTestBlock::class, $restored);
        self::assertSame(Facing::EAST, $restored->getFacing());
        self::assertTrue($restored->isTop());
        self::assertTrue($restored->isOpen());
    }

    public function testAllProvidesEveryTrapdoorStateInStableOrder(): void
    {
        $states = TrapdoorBlockState::all();

        self::assertCount(16, $states);
        self::assertSame([Facing::NORTH, false, false], [$states[0]->facing, $states[0]->top, $states[0]->open]);
        self::assertSame([Facing::NORTH, false, true], [$states[1]->facing, $states[1]->top, $states[1]->open]);
        self::assertSame([Facing::EAST, false, false], [$states[4]->facing, $states[4]->top, $states[4]->open]);
        self::assertSame([Facing::WEST, true, true], [$states[15]->facing, $states[15]->top, $states[15]->open]);
    }

    public function testRequiresEveryTrapdoorStateExactlyOnce(): void
    {
        $states = TrapdoorBlockState::all();
        $states[1] = $states[0];

        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition(array_values($states));
    }

    public function testRejectsNonHorizontalFacing(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new TrapdoorBlockState(Facing::UP, false, false);
    }

    /**
     * @param list<TrapdoorBlockState> $clientStateOrder
     * @return BlockDefinition<TrapdoorFactoryTestBlock>
     */
    private function createDefinition(array $clientStateOrder): BlockDefinition
    {
        return TrapdoorBlockDefinitionFactory::create(
            identifier: "test:trapdoor",
            facingPropertyName: "test:trapdoor_facing",
            topPropertyName: "test:trapdoor_top",
            openPropertyName: "test:trapdoor_open",
            className: TrapdoorFactoryTestBlock::class,
            factory: static fn(int $typeId): TrapdoorFactoryTestBlock => new TrapdoorFactoryTestBlock(new BlockIdentifier($typeId)),
            palette: BlockPalette::fullCube("test:trapdoor"),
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
                default => throw new LogicException("Unexpected trapdoor state tag type"),
            };
        }
        return $values;
    }

    /** @return array<string, int|string> */
    private function stateValuesForCombination(TrapdoorBlockState $state): array
    {
        return [
            "test:trapdoor_facing" => match ($state->facing) {
                Facing::NORTH => HorizontalFacingStateValue::NORTH,
                Facing::EAST => HorizontalFacingStateValue::EAST,
                Facing::SOUTH => HorizontalFacingStateValue::SOUTH,
                Facing::WEST => HorizontalFacingStateValue::WEST,
                default => throw new LogicException("Unexpected trapdoor facing"),
            },
            "test:trapdoor_top" => $state->top ? 1 : 0,
            "test:trapdoor_open" => $state->open ? 1 : 0,
        ];
    }
}

final class TrapdoorFactoryTestBlock extends Trapdoor
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Factory Test", new BlockTypeInfo(new BlockBreakInfo(1.0)));
    }
}
