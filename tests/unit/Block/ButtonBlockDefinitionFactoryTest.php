<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Block\AnyFacingStateValue;
use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\ButtonBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\ButtonBlockState;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Button;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\math\Facing;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\IntTag;

final class ButtonBlockDefinitionFactoryTest extends TestCase
{
    public function testMapsNativeButtonStateAndPreservesClientOrder(): void
    {
        $clientStateOrder = array_reverse(ButtonBlockState::all());
        $definition = $this->createDefinition($clientStateOrder);
        $registeredClientStateOrder = $definition->clientStateOrder ?? throw new LogicException("Button factory did not define client state order");

        self::assertCount(12, $registeredClientStateOrder);
        self::assertSame(
            $this->stateValuesForCombination($clientStateOrder[0]),
            $this->stateValues($registeredClientStateOrder[0]),
        );

        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);

        $button = (new ButtonFactoryTestBlock(new BlockIdentifier(5200)))
            ->setFacing(Facing::WEST)
            ->setPressed(true);
        $serialized = $serializeState($button);

        self::assertSame([
            "test:button_facing" => AnyFacingStateValue::WEST,
            "test:button_pressed" => 1,
        ], $this->stateValues($serialized));

        $restored = $deserializeState(5200, new BlockStateReader($serialized));
        self::assertInstanceOf(ButtonFactoryTestBlock::class, $restored);
        self::assertSame(Facing::WEST, $restored->getFacing());
        self::assertTrue($restored->isPressed());
    }

    public function testStateValuesMatchPinnedAxolotlFacingMapping(): void
    {
        self::assertSame([
            Facing::DOWN => ButtonBlockDefinitionFactory::FACING_DOWN,
            Facing::UP => ButtonBlockDefinitionFactory::FACING_UP,
            Facing::NORTH => ButtonBlockDefinitionFactory::FACING_NORTH,
            Facing::SOUTH => ButtonBlockDefinitionFactory::FACING_SOUTH,
            Facing::WEST => ButtonBlockDefinitionFactory::FACING_WEST,
            Facing::EAST => ButtonBlockDefinitionFactory::FACING_EAST,
        ], [
            Facing::DOWN => AnyFacingStateValue::fromNativeFacing(Facing::DOWN),
            Facing::UP => AnyFacingStateValue::fromNativeFacing(Facing::UP),
            Facing::NORTH => AnyFacingStateValue::fromNativeFacing(Facing::NORTH),
            Facing::SOUTH => AnyFacingStateValue::fromNativeFacing(Facing::SOUTH),
            Facing::WEST => AnyFacingStateValue::fromNativeFacing(Facing::WEST),
            Facing::EAST => AnyFacingStateValue::fromNativeFacing(Facing::EAST),
        ]);
    }

    public function testAllContainsEveryFacingAndPressedCombination(): void
    {
        $states = ButtonBlockState::all();

        self::assertCount(12, $states);
        self::assertSame([Facing::DOWN, false], [$states[0]->facing, $states[0]->pressed]);
        self::assertSame([Facing::DOWN, true], [$states[1]->facing, $states[1]->pressed]);
        self::assertSame([Facing::UP, false], [$states[2]->facing, $states[2]->pressed]);
        self::assertSame([Facing::EAST, true], [$states[11]->facing, $states[11]->pressed]);
    }

    public function testRejectsIncompleteClientStateOrder(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition([new ButtonBlockState(Facing::DOWN, false)]);
    }

    public function testRejectsDuplicateClientStateCombination(): void
    {
        $states = ButtonBlockState::all();
        $duplicatedStates = [];
        foreach ($states as $index => $state) {
            $duplicatedStates[] = $index === 1 ? $states[0] : $state;
        }

        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition($duplicatedStates);
    }

    public function testRejectsInvalidFacing(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new ButtonBlockState(AnyFacingStateValue::EAST + 1, false);
    }

    /**
     * @param list<ButtonBlockState> $clientStateOrder
     * @return BlockDefinition<ButtonFactoryTestBlock>
     */
    private function createDefinition(array $clientStateOrder): BlockDefinition
    {
        return ButtonBlockDefinitionFactory::create(
            identifier: "test:button",
            facingPropertyName: "test:button_facing",
            pressedPropertyName: "test:button_pressed",
            className: ButtonFactoryTestBlock::class,
            factory: static fn(int $typeId): ButtonFactoryTestBlock => new ButtonFactoryTestBlock(new BlockIdentifier($typeId)),
            palette: BlockPalette::fullCube("test:button"),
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
                default => throw new LogicException("Unexpected button state tag type"),
            };
        }
        return $values;
    }

    /** @return array<string, int> */
    private function stateValuesForCombination(ButtonBlockState $state): array
    {
        return [
            "test:button_facing" => AnyFacingStateValue::fromNativeFacing($state->facing),
            "test:button_pressed" => $state->pressed ? 1 : 0,
        ];
    }
}

final class ButtonFactoryTestBlock extends Button
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Factory Test", new BlockTypeInfo(new BlockBreakInfo(1.0)));
    }

    protected function getActivationTime(): int
    {
        return 20;
    }
}
