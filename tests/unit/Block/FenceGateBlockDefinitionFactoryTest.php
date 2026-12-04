<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\FenceGateBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\FenceGateBlockState;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\FenceGate;
use pocketmine\block\utils\WoodType;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\math\Facing;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\StringTag;

final class FenceGateBlockDefinitionFactoryTest extends TestCase
{
    public function testMapsNativeFenceGateStatesAndPreservesClientOrder(): void
    {
        $clientStateOrder = array_reverse(FenceGateBlockState::all());
        $definition = $this->createDefinition($clientStateOrder);
        $registeredClientStateOrder = $definition->clientStateOrder ?? throw new LogicException("Fence gate factory did not define client state order");

        self::assertCount(16, $registeredClientStateOrder);
        self::assertSame(
            $this->stateValuesForCombination($clientStateOrder[0]),
            $this->stateValues($registeredClientStateOrder[0]),
        );

        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);

        $gate = (new FenceGateFactoryTestBlock(new BlockIdentifier(4500)))
            ->setFacing(Facing::WEST)
            ->setOpen(true)
            ->setInWall(true);
        $serialized = $serializeState($gate);

        self::assertSame([
            "test:fence_gate_facing" => FenceGateBlockDefinitionFactory::FACING_WEST,
            "test:fence_gate_open" => 1,
            "test:fence_gate_in_wall" => 1,
        ], $this->stateValues($serialized));

        $restored = $deserializeState(4500, new BlockStateReader($serialized));
        self::assertInstanceOf(FenceGateFactoryTestBlock::class, $restored);
        self::assertSame(Facing::WEST, $restored->getFacing());
        self::assertTrue($restored->isOpen());
        self::assertTrue($restored->isInWall());
    }

    public function testAllProvidesEveryGateStateInStableOrder(): void
    {
        $states = FenceGateBlockState::all();

        self::assertCount(16, $states);
        self::assertSame([Facing::NORTH, false, false], [$states[0]->facing, $states[0]->open, $states[0]->inWall]);
        self::assertSame([Facing::NORTH, false, true], [$states[1]->facing, $states[1]->open, $states[1]->inWall]);
        self::assertSame([Facing::EAST, false, false], [$states[4]->facing, $states[4]->open, $states[4]->inWall]);
        self::assertSame([Facing::WEST, true, true], [$states[15]->facing, $states[15]->open, $states[15]->inWall]);
    }

    public function testRequiresEveryFenceGateStateExactlyOnce(): void
    {
        $states = FenceGateBlockState::all();
        $states[1] = $states[0];

        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition(array_values($states));
    }

    public function testRejectsNonHorizontalFacing(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new FenceGateBlockState(Facing::UP, false, false);
    }

    /**
     * @param list<FenceGateBlockState> $clientStateOrder
     * @return BlockDefinition<FenceGateFactoryTestBlock>
     */
    private function createDefinition(array $clientStateOrder): BlockDefinition
    {
        return FenceGateBlockDefinitionFactory::create(
            identifier: "test:fence_gate",
            facingPropertyName: "test:fence_gate_facing",
            openPropertyName: "test:fence_gate_open",
            inWallPropertyName: "test:fence_gate_in_wall",
            className: FenceGateFactoryTestBlock::class,
            factory: static fn(int $typeId): FenceGateFactoryTestBlock => new FenceGateFactoryTestBlock(new BlockIdentifier($typeId)),
            palette: BlockPalette::fullCube("test:fence_gate"),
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
                default => throw new LogicException("Unexpected fence gate state tag type"),
            };
        }
        return $values;
    }

    /** @return array<string, int|string> */
    private function stateValuesForCombination(FenceGateBlockState $state): array
    {
        return [
            "test:fence_gate_facing" => match ($state->facing) {
                Facing::NORTH => FenceGateBlockDefinitionFactory::FACING_NORTH,
                Facing::EAST => FenceGateBlockDefinitionFactory::FACING_EAST,
                Facing::SOUTH => FenceGateBlockDefinitionFactory::FACING_SOUTH,
                Facing::WEST => FenceGateBlockDefinitionFactory::FACING_WEST,
                default => throw new LogicException("Unexpected fence gate facing"),
            },
            "test:fence_gate_open" => $state->open ? 1 : 0,
            "test:fence_gate_in_wall" => $state->inWall ? 1 : 0,
        ];
    }
}

final class FenceGateFactoryTestBlock extends FenceGate
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Factory Test", new BlockTypeInfo(new BlockBreakInfo(1.0)), WoodType::OAK);
    }
}
