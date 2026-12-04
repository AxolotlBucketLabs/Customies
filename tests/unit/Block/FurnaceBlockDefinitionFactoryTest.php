<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\FurnaceBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\FurnaceBlockState;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Furnace;
use pocketmine\crafting\FurnaceType;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\math\Facing;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\StringTag;

final class FurnaceBlockDefinitionFactoryTest extends TestCase
{
    public function testMapsFacingAndLitStateAndPreservesClientOrder(): void
    {
        $clientStateOrder = array_reverse(FurnaceBlockState::all());
        $definition = $this->createDefinition($clientStateOrder);
        $registeredClientStateOrder = $definition->clientStateOrder ?? throw new LogicException("Furnace factory did not define client state order");

        self::assertCount(8, $registeredClientStateOrder);
        self::assertSame(
            [
                "test:furnace_facing" => "west",
                "test:furnace_lit" => 1,
            ],
            $this->stateValues($registeredClientStateOrder[0]),
        );

        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);

        $furnace = (new FurnaceFactoryTestBlock(new BlockIdentifier(5500)))
            ->setFacing(Facing::WEST)
            ->setLit(true);
        $serialized = $serializeState($furnace);

        self::assertSame([
            "test:furnace_facing" => "west",
            "test:furnace_lit" => 1,
        ], $this->stateValues($serialized));

        $restored = $deserializeState(5500, new BlockStateReader($serialized));
        self::assertInstanceOf(FurnaceFactoryTestBlock::class, $restored);
        self::assertSame(Facing::WEST, $restored->getFacing());
        self::assertTrue($restored->isLit());
    }

    public function testAllContainsEachHorizontalFacingAndLitCombination(): void
    {
        $states = FurnaceBlockState::all();

        self::assertCount(8, $states);
        self::assertSame([Facing::NORTH, Facing::NORTH, Facing::EAST, Facing::EAST, Facing::SOUTH, Facing::SOUTH, Facing::WEST, Facing::WEST], array_map(
            static fn(FurnaceBlockState $state): int => $state->facing,
            $states,
        ));
        self::assertSame([false, true, false, true, false, true, false, true], array_map(
            static fn(FurnaceBlockState $state): bool => $state->lit,
            $states,
        ));
    }

    public function testRejectsIncompleteClientStateOrder(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition(array_slice(FurnaceBlockState::all(), 1));
    }

    public function testRejectsDuplicateClientState(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition([
            new FurnaceBlockState(Facing::NORTH, false),
            new FurnaceBlockState(Facing::NORTH, true),
            new FurnaceBlockState(Facing::EAST, false),
            new FurnaceBlockState(Facing::EAST, true),
            new FurnaceBlockState(Facing::SOUTH, false),
            new FurnaceBlockState(Facing::SOUTH, true),
            new FurnaceBlockState(Facing::WEST, false),
            new FurnaceBlockState(Facing::NORTH, false),
        ]);
    }

    /**
     * @param list<FurnaceBlockState> $clientStateOrder
     * @return BlockDefinition<FurnaceFactoryTestBlock>
     */
    private function createDefinition(array $clientStateOrder): BlockDefinition
    {
        return FurnaceBlockDefinitionFactory::create(
            identifier: "test:furnace",
            facingPropertyName: "test:furnace_facing",
            litPropertyName: "test:furnace_lit",
            className: FurnaceFactoryTestBlock::class,
            factory: static fn(int $typeId): FurnaceFactoryTestBlock => new FurnaceFactoryTestBlock(new BlockIdentifier($typeId)),
            palette: BlockPalette::fullCube("test:furnace"),
            clientStateOrder: $clientStateOrder,
        );
    }

    /** @return array<string, int|string> */
    private function stateValues(BlockStateData $state): array
    {
        $values = [];
        foreach ($state->getStates() as $name => $tag) {
            if ($tag instanceof ByteTag) {
                $values[$name] = $tag->getValue();
            } elseif ($tag instanceof StringTag) {
                $values[$name] = $tag->getValue();
            } else {
                throw new LogicException("Furnace states must use byte or string tags");
            }
        }
        return $values;
    }
}

final class FurnaceFactoryTestBlock extends Furnace
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Factory Test", new BlockTypeInfo(new BlockBreakInfo(1.0)), FurnaceType::FURNACE);
    }
}
