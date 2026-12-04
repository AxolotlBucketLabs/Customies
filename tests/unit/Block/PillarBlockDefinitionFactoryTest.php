<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\PillarBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\PillarBlockState;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\SimplePillar;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\math\Axis;
use pocketmine\nbt\tag\StringTag;

final class PillarBlockDefinitionFactoryTest extends TestCase
{
    public function testMapsNativePillarAxisAndPreservesClientOrder(): void
    {
        $clientStateOrder = array_reverse(PillarBlockState::all());
        $definition = $this->createDefinition($clientStateOrder);
        $registeredClientStateOrder = $definition->clientStateOrder ?? throw new LogicException("Pillar factory did not define client state order");

        self::assertCount(3, $registeredClientStateOrder);
        self::assertSame(
            ["test:pillar_axis" => "z"],
            $this->stateValues($registeredClientStateOrder[0]),
        );

        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);

        $pillar = (new PillarFactoryTestBlock(new BlockIdentifier(5500)))->setAxis(Axis::X);
        $serialized = $serializeState($pillar);

        self::assertSame(["test:pillar_axis" => "x"], $this->stateValues($serialized));

        $restored = $deserializeState(5500, new BlockStateReader($serialized));
        self::assertInstanceOf(PillarFactoryTestBlock::class, $restored);
        self::assertSame(Axis::X, $restored->getAxis());
    }

    public function testAllContainsEveryAxisInBedrockValueOrder(): void
    {
        self::assertSame([Axis::X, Axis::Y, Axis::Z], array_map(
            static fn(PillarBlockState $state): int => $state->axis,
            PillarBlockState::all(),
        ));
    }

    public function testRejectsIncompleteClientStateOrder(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition([new PillarBlockState(Axis::X)]);
    }

    public function testRejectsDuplicateClientState(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition([
            new PillarBlockState(Axis::X),
            new PillarBlockState(Axis::X),
            new PillarBlockState(Axis::Z),
        ]);
    }

    public function testRejectsInvalidAxis(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new PillarBlockState(-1);
    }

    /**
     * @param list<PillarBlockState> $clientStateOrder
     * @return BlockDefinition<PillarFactoryTestBlock>
     */
    private function createDefinition(array $clientStateOrder): BlockDefinition
    {
        return PillarBlockDefinitionFactory::create(
            identifier: "test:pillar",
            axisPropertyName: "test:pillar_axis",
            className: PillarFactoryTestBlock::class,
            factory: static fn(int $typeId): PillarFactoryTestBlock => new PillarFactoryTestBlock(new BlockIdentifier($typeId)),
            palette: BlockPalette::fullCube("test:pillar"),
            clientStateOrder: $clientStateOrder,
        );
    }

    /** @return array<string, string> */
    private function stateValues(BlockStateData $state): array
    {
        $values = [];
        foreach ($state->getStates() as $name => $tag) {
            if (!$tag instanceof StringTag) {
                throw new LogicException("Pillar axis state must use a string tag");
            }
            $values[$name] = $tag->getValue();
        }
        return $values;
    }
}

final class PillarFactoryTestBlock extends SimplePillar
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct(
            $identifier,
            "Factory Test",
            new BlockTypeInfo(new BlockBreakInfo(1.0)),
        );
    }
}
