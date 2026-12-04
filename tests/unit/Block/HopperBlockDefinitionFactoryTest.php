<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Block\AnyFacingStateValue;
use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\HopperBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\HopperBlockState;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Hopper;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\math\Facing;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\IntTag;

final class HopperBlockDefinitionFactoryTest extends TestCase
{
    public function testMapsNativeHopperStateAndPreservesClientOrder(): void
    {
        $clientStateOrder = array_reverse(HopperBlockState::all());
        $definition = $this->createDefinition($clientStateOrder);
        $registeredClientStateOrder = $definition->clientStateOrder ?? throw new LogicException("Hopper factory did not define client state order");

        self::assertCount(10, $registeredClientStateOrder);
        self::assertSame(
            $this->stateValuesForCombination($clientStateOrder[0]),
            $this->stateValues($registeredClientStateOrder[0]),
        );

        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);

        $hopper = (new HopperFactoryTestBlock(new BlockIdentifier(5300)))
            ->setFacing(Facing::EAST)
            ->setPowered(true);
        $serialized = $serializeState($hopper);

        self::assertSame([
            "test:hopper_facing" => AnyFacingStateValue::EAST,
            "test:hopper_powered" => 1,
        ], $this->stateValues($serialized));

        $restored = $deserializeState(5300, new BlockStateReader($serialized));
        self::assertInstanceOf(HopperFactoryTestBlock::class, $restored);
        self::assertSame(Facing::EAST, $restored->getFacing());
        self::assertTrue($restored->isPowered());
    }

    public function testAllContainsFiveAllowedFacingsAndTwoPowerStates(): void
    {
        $states = HopperBlockState::all();

        self::assertCount(10, $states);
        self::assertSame([Facing::DOWN, false], [$states[0]->facing, $states[0]->powered]);
        self::assertSame([Facing::DOWN, true], [$states[1]->facing, $states[1]->powered]);
        self::assertSame([Facing::NORTH, false], [$states[2]->facing, $states[2]->powered]);
        self::assertSame([Facing::EAST, true], [$states[9]->facing, $states[9]->powered]);
    }

    public function testRejectsUpwardFacing(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new HopperBlockState(Facing::UP, false);
    }

    public function testRejectsIncompleteClientStateOrder(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition([new HopperBlockState(Facing::DOWN, false)]);
    }

    public function testRejectsDuplicateClientStateCombination(): void
    {
        $states = HopperBlockState::all();
        $duplicatedStates = [];
        foreach ($states as $index => $state) {
            $duplicatedStates[] = $index === 1 ? $states[0] : $state;
        }

        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition($duplicatedStates);
    }

    /**
     * @param list<HopperBlockState> $clientStateOrder
     * @return BlockDefinition<HopperFactoryTestBlock>
     */
    private function createDefinition(array $clientStateOrder): BlockDefinition
    {
        return HopperBlockDefinitionFactory::create(
            identifier: "test:hopper",
            facingPropertyName: "test:hopper_facing",
            poweredPropertyName: "test:hopper_powered",
            className: HopperFactoryTestBlock::class,
            factory: static fn(int $typeId): HopperFactoryTestBlock => new HopperFactoryTestBlock(new BlockIdentifier($typeId)),
            palette: BlockPalette::fullCube("test:hopper"),
            clientStateOrder: $clientStateOrder,
        );
    }

    /** @return array<string, int> */
    private function stateValues(BlockStateData $state): array
    {
        $values = [];
        foreach ($state->getStates() as $name => $tag) {
            $values[$name] = match (true) {
                $tag instanceof IntTag => $tag->getValue(),
                $tag instanceof ByteTag => $tag->getValue(),
                default => throw new LogicException("Unexpected hopper state tag type"),
            };
        }
        return $values;
    }

    /** @return array<string, int> */
    private function stateValuesForCombination(HopperBlockState $state): array
    {
        return [
            "test:hopper_facing" => AnyFacingStateValue::fromNativeFacing($state->facing),
            "test:hopper_powered" => $state->powered ? 1 : 0,
        ];
    }
}

final class HopperFactoryTestBlock extends Hopper
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Factory Test", new BlockTypeInfo(new BlockBreakInfo(1.0)));
    }
}
