<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\HorizontalFacingBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\HorizontalFacingBlockState;
use AxolotlBucketLabs\Customies\Block\HorizontalFacingStateValue;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Ladder;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\math\Facing;
use pocketmine\nbt\tag\StringTag;

final class HorizontalFacingBlockDefinitionFactoryTest extends TestCase
{
    public function testMapsNativeFacingAndPreservesClientOrder(): void
    {
        $clientStateOrder = array_reverse(HorizontalFacingBlockState::all());
        $definition = $this->createDefinition($clientStateOrder);
        $registeredClientStateOrder = $definition->clientStateOrder ?? throw new LogicException("Facing factory did not define client state order");

        self::assertCount(4, $registeredClientStateOrder);
        self::assertSame(
            ["test:ladder_facing" => HorizontalFacingBlockDefinitionFactory::WEST],
            $this->stateValues($registeredClientStateOrder[0]),
        );

        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);

        $block = (new HorizontalFacingFactoryTestBlock(new BlockIdentifier(4700)))->setFacing(Facing::SOUTH);
        $serialized = $serializeState($block);

        self::assertSame(["test:ladder_facing" => HorizontalFacingBlockDefinitionFactory::SOUTH], $this->stateValues($serialized));

        $restored = $deserializeState(4700, new BlockStateReader($serialized));
        self::assertInstanceOf(HorizontalFacingFactoryTestBlock::class, $restored);
        self::assertSame(Facing::SOUTH, $restored->getFacing());
    }

    public function testAllReturnsHorizontalDirectionsInStableOrder(): void
    {
        self::assertSame(
            [Facing::NORTH, Facing::EAST, Facing::SOUTH, Facing::WEST],
            array_map(static fn(HorizontalFacingBlockState $state): int => $state->facing, HorizontalFacingBlockState::all()),
        );
    }

    public function testMapsNativeDirectionsToBedrockValuesAndBack(): void
    {
        $values = [
            Facing::NORTH => HorizontalFacingStateValue::NORTH,
            Facing::EAST => HorizontalFacingStateValue::EAST,
            Facing::SOUTH => HorizontalFacingStateValue::SOUTH,
            Facing::WEST => HorizontalFacingStateValue::WEST,
        ];

        foreach ($values as $facing => $value) {
            self::assertSame($value, HorizontalFacingStateValue::fromNativeFacing($facing));
            self::assertSame($facing, HorizontalFacingStateValue::toNativeFacing($value));
        }
    }

    public function testRejectsUnknownBedrockFacingValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        HorizontalFacingStateValue::toNativeFacing("up");
    }

    public function testRejectsNonHorizontalFacing(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new HorizontalFacingBlockState(Facing::UP);
    }

    public function testRejectsDuplicateClientStates(): void
    {
        $states = HorizontalFacingBlockState::all();
        $states[1] = $states[0];

        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition(array_values($states));
    }

    /**
     * @param list<HorizontalFacingBlockState> $clientStateOrder
     * @return BlockDefinition<HorizontalFacingFactoryTestBlock>
     */
    private function createDefinition(array $clientStateOrder): BlockDefinition
    {
        return HorizontalFacingBlockDefinitionFactory::create(
            identifier: "test:ladder",
            propertyName: "test:ladder_facing",
            className: HorizontalFacingFactoryTestBlock::class,
            factory: static fn(int $typeId): HorizontalFacingFactoryTestBlock => new HorizontalFacingFactoryTestBlock(new BlockIdentifier($typeId)),
            palette: BlockPalette::fullCube("test:ladder"),
            clientStateOrder: $clientStateOrder,
        );
    }

    /** @return array<string, string> */
    private function stateValues(BlockStateData $state): array
    {
        $values = [];
        foreach ($state->getStates() as $name => $tag) {
            if (!$tag instanceof StringTag) {
                throw new LogicException("Unexpected horizontal facing state tag type");
            }
            $values[$name] = $tag->getValue();
        }
        return $values;
    }
}

final class HorizontalFacingFactoryTestBlock extends Ladder
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Factory Test", new BlockTypeInfo(new BlockBreakInfo(1.0)));
    }
}
