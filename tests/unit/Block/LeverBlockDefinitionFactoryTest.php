<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\LeverBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\LeverBlockState;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Lever;
use pocketmine\block\utils\LeverFacing;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\StringTag;

final class LeverBlockDefinitionFactoryTest extends TestCase
{
    public function testMapsNativeLeverStatesAndPreservesClientOrder(): void
    {
        $clientStateOrder = array_reverse(LeverBlockState::all());
        $definition = $this->createDefinition($clientStateOrder);
        $registeredClientStateOrder = $definition->clientStateOrder ?? throw new LogicException("Lever factory did not define client state order");

        self::assertCount(16, $registeredClientStateOrder);
        self::assertSame(
            $this->stateValuesForCombination($clientStateOrder[0]),
            $this->stateValues($registeredClientStateOrder[0]),
        );

        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);

        $lever = (new LeverFactoryTestBlock(new BlockIdentifier(5000)))
            ->setFacing(LeverFacing::DOWN_AXIS_Z)
            ->setActivated(true);
        $serialized = $serializeState($lever);

        self::assertSame([
            "test:lever_direction" => LeverBlockDefinitionFactory::DIRECTION_DOWN_NORTH_SOUTH,
            "test:lever_activated" => 1,
        ], $this->stateValues($serialized));

        $restored = $deserializeState(5000, new BlockStateReader($serialized));
        self::assertInstanceOf(LeverFactoryTestBlock::class, $restored);
        self::assertSame(LeverFacing::DOWN_AXIS_Z, $restored->getFacing());
        self::assertTrue($restored->isActivated());
    }

    public function testAllProvidesEveryLeverFacingWithBothActivationStates(): void
    {
        $states = LeverBlockState::all();

        self::assertCount(16, $states);
        self::assertSame(LeverFacing::UP_AXIS_X, $states[0]->facing);
        self::assertFalse($states[0]->activated);
        self::assertTrue($states[1]->activated);
        self::assertSame(LeverFacing::WEST, $states[14]->facing);
        self::assertTrue($states[15]->activated);
    }

    public function testRequiresEveryLeverStateExactlyOnce(): void
    {
        $states = LeverBlockState::all();
        $states[1] = $states[0];

        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition(array_values($states));
    }

    /**
     * @param list<LeverBlockState> $clientStateOrder
     * @return BlockDefinition<LeverFactoryTestBlock>
     */
    private function createDefinition(array $clientStateOrder): BlockDefinition
    {
        return LeverBlockDefinitionFactory::create(
            identifier: "test:lever",
            directionPropertyName: "test:lever_direction",
            activatedPropertyName: "test:lever_activated",
            className: LeverFactoryTestBlock::class,
            factory: static fn(int $typeId): LeverFactoryTestBlock => new LeverFactoryTestBlock(new BlockIdentifier($typeId)),
            palette: BlockPalette::fullCube("test:lever"),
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
                default => throw new LogicException("Unexpected lever state tag type"),
            };
        }
        return $values;
    }

    /** @return array<string, int|string> */
    private function stateValuesForCombination(LeverBlockState $state): array
    {
        return [
            "test:lever_direction" => match ($state->facing) {
                LeverFacing::UP_AXIS_X => LeverBlockDefinitionFactory::DIRECTION_UP_EAST_WEST,
                LeverFacing::UP_AXIS_Z => LeverBlockDefinitionFactory::DIRECTION_UP_NORTH_SOUTH,
                LeverFacing::DOWN_AXIS_X => LeverBlockDefinitionFactory::DIRECTION_DOWN_EAST_WEST,
                LeverFacing::DOWN_AXIS_Z => LeverBlockDefinitionFactory::DIRECTION_DOWN_NORTH_SOUTH,
                LeverFacing::NORTH => LeverBlockDefinitionFactory::DIRECTION_NORTH,
                LeverFacing::EAST => LeverBlockDefinitionFactory::DIRECTION_EAST,
                LeverFacing::SOUTH => LeverBlockDefinitionFactory::DIRECTION_SOUTH,
                LeverFacing::WEST => LeverBlockDefinitionFactory::DIRECTION_WEST,
            },
            "test:lever_activated" => $state->activated ? 1 : 0,
        ];
    }
}

final class LeverFactoryTestBlock extends Lever
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Factory Test", new BlockTypeInfo(new BlockBreakInfo(1.0)));
    }
}
