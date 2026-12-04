<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\LanternBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\LanternBlockState;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Lantern;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\nbt\tag\ByteTag;

final class LanternBlockDefinitionFactoryTest extends TestCase
{
    public function testMapsNativeHangingStateAndPreservesClientOrder(): void
    {
        $clientStateOrder = array_reverse(LanternBlockState::all());
        $definition = $this->createDefinition($clientStateOrder);
        $registeredClientStateOrder = $definition->clientStateOrder ?? throw new LogicException("Lantern factory did not define client state order");

        self::assertCount(2, $registeredClientStateOrder);
        self::assertSame(
            ["test:lantern_hanging" => $clientStateOrder[0]->hanging ? 1 : 0],
            $this->stateValues($registeredClientStateOrder[0]),
        );

        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);

        $lantern = (new LanternFactoryTestBlock(new BlockIdentifier(5400)))->setHanging(true);
        $serialized = $serializeState($lantern);

        self::assertSame(["test:lantern_hanging" => 1], $this->stateValues($serialized));

        $restored = $deserializeState(5400, new BlockStateReader($serialized));
        self::assertInstanceOf(LanternFactoryTestBlock::class, $restored);
        self::assertTrue($restored->isHanging());
    }

    public function testAllContainsFloorThenCeilingState(): void
    {
        self::assertSame([false, true], array_map(
            static fn(LanternBlockState $state): bool => $state->hanging,
            LanternBlockState::all(),
        ));
    }

    public function testRejectsIncompleteClientStateOrder(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition([new LanternBlockState(false)]);
    }

    public function testRejectsDuplicateClientState(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->createDefinition([new LanternBlockState(false), new LanternBlockState(false)]);
    }

    /**
     * @param list<LanternBlockState> $clientStateOrder
     * @return BlockDefinition<LanternFactoryTestBlock>
     */
    private function createDefinition(array $clientStateOrder): BlockDefinition
    {
        return LanternBlockDefinitionFactory::create(
            identifier: "test:lantern",
            hangingPropertyName: "test:lantern_hanging",
            className: LanternFactoryTestBlock::class,
            factory: static fn(int $typeId): LanternFactoryTestBlock => new LanternFactoryTestBlock(new BlockIdentifier($typeId)),
            palette: BlockPalette::fullCube("test:lantern"),
            clientStateOrder: $clientStateOrder,
        );
    }

    /** @return array<string, int> */
    private function stateValues(BlockStateData $state): array
    {
        $values = [];
        foreach ($state->getStates() as $name => $tag) {
            if (!$tag instanceof ByteTag) {
                throw new LogicException("Lantern hanging state must use a byte tag");
            }
            $values[$name] = $tag->getValue();
        }
        return $values;
    }
}

final class LanternFactoryTestBlock extends Lantern
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Factory Test", new BlockTypeInfo(new BlockBreakInfo(1.0)), 15);
    }
}
