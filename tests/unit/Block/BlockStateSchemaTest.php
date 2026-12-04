<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Block;

use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\BlockPaletteKey;
use AxolotlBucketLabs\Customies\Block\BlockStateProperty;
use AxolotlBucketLabs\Customies\Block\BlockStateSchema;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\Block;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\utils\Lightable;
use pocketmine\block\utils\LightableTrait;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\data\runtime\RuntimeDataDescriber;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\tag\StringTag;

enum BlockStateSchemaTestMode: string
{
    case CALM = "calm";
    case CHARGED = "charged";
}

enum BlockStateSchemaTestLevel: int
{
    case LOW = 0;
    case HIGH = 1;
}

enum BlockStateSchemaOutOfRangeLevel: int
{
    case ABOVE_NBT_RANGE = 2147483648;
}

final class BlockStateSchemaTestBlock extends Block
{
    public function __construct(
        BlockIdentifier $identifier,
        private bool $enabled = false,
        private int $level = 0,
        private BlockStateSchemaTestMode $mode = BlockStateSchemaTestMode::CALM,
    ) {
        parent::__construct($identifier, "Block State Schema Test", new BlockTypeInfo(new BlockBreakInfo(1.0)));
    }

    protected function describeBlockOnlyState(RuntimeDataDescriber $writer): void
    {
        $writer->bool($this->enabled);
        $writer->int(1, $this->level);
        $writer->enum($this->mode);
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    public function setEnabled(bool $enabled): void
    {
        $this->enabled = $enabled;
    }

    public function getLevel(): int
    {
        return $this->level;
    }

    public function setLevel(int $level): void
    {
        $this->level = $level;
    }

    public function getMode(): BlockStateSchemaTestMode
    {
        return $this->mode;
    }

    public function setMode(BlockStateSchemaTestMode $mode): void
    {
        $this->mode = $mode;
    }
}

final class BlockStateSchemaLightableTestBlock extends Block implements Lightable
{
    use LightableTrait;

    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Lightable Block State Schema Test", new BlockTypeInfo(new BlockBreakInfo(1.0)));
    }

    protected function describeBlockOnlyState(RuntimeDataDescriber $writer): void
    {
        $writer->bool($this->lit);
    }
}

final class BlockStateSchemaTest extends TestCase
{
    private const BLOCK_ID = "customies_test:state_schema_block";
    private const ENABLED_PROPERTY = "customies_test:enabled";
    private const LEVEL_PROPERTY = "customies_test:level";
    private const MODE_PROPERTY = "customies_test:mode";

    public function testBuildsTypedPaletteAndStateCallbacks(): void
    {
        $definition = $this->schema()->definition(BlockPalette::fullCube("customies_test:state_schema_block"));

        $block = new BlockStateSchemaTestBlock(new BlockIdentifier(5000), true, 1, BlockStateSchemaTestMode::CHARGED);
        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);
        $state = $serializeState($block);
        self::assertSame(self::BLOCK_ID, $state->getName());
        self::assertInstanceOf(ByteTag::class, $state->getState(self::ENABLED_PROPERTY));
        self::assertSame(1, $state->getState(self::ENABLED_PROPERTY)->getValue());
        self::assertInstanceOf(IntTag::class, $state->getState(self::LEVEL_PROPERTY));
        self::assertSame(1, $state->getState(self::LEVEL_PROPERTY)->getValue());
        self::assertInstanceOf(StringTag::class, $state->getState(self::MODE_PROPERTY));
        self::assertSame("charged", $state->getState(self::MODE_PROPERTY)->getValue());

        $reader = new BlockStateReader($state);
        $restored = $deserializeState(5000, $reader);
        self::assertInstanceOf(BlockStateSchemaTestBlock::class, $restored);
        self::assertTrue($restored->isEnabled());
        self::assertSame(1, $restored->getLevel());
        self::assertSame(BlockStateSchemaTestMode::CHARGED, $restored->getMode());
        $reader->checkUnreadProperties();

        $properties = $definition->palette->toNbt()->getListTag(BlockPaletteKey::PROPERTIES, CompoundTag::class);
        self::assertNotNull($properties);
        self::assertCount(3, $properties->getValue());
        $enabledValues = $properties->get(0)->getListTag(BlockPaletteKey::ENUM);
        self::assertNotNull($enabledValues);
        $enabledTagValues = [];
        foreach ($enabledValues->getValue() as $tag) {
            self::assertInstanceOf(ByteTag::class, $tag);
            $enabledTagValues[] = $tag->getValue();
        }
        self::assertSame([0, 1], $enabledTagValues);
    }

    public function testRejectsStateValuesOutsideDeclaredRange(): void
    {
        $definition = $this->schema()->definition(BlockPalette::fullCube("customies_test:state_schema_block"));
        $block = new BlockStateSchemaTestBlock(new BlockIdentifier(5000));
        $block->setLevel(2);

        $this->expectException(InvalidArgumentException::class);
        $serializeState = $definition->serializeState;
        self::assertNotNull($serializeState);
        $serializeState($block);
    }

    public function testRejectsIncompleteClientStateOrder(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->schema()->clientStateOrder([
            [self::ENABLED_PROPERTY => false, self::LEVEL_PROPERTY => 0, self::MODE_PROPERTY => BlockStateSchemaTestMode::CALM],
        ])->definition(BlockPalette::fullCube("customies_test:state_schema_block"));
    }

    public function testRejectsDuplicateStateProperty(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->schema()->boolean(self::ENABLED_PROPERTY, static fn(BlockStateSchemaTestBlock $block): bool => $block->isEnabled(), static function (BlockStateSchemaTestBlock $block, bool $value): void {
            $block->setEnabled($value);
        });
    }

    public function testLightableMapsLitStateAndRoundTrips(): void
    {
        $schema = BlockStateSchema::create(
            "customies_test:lightable_block",
            BlockStateSchemaLightableTestBlock::class,
            static fn(int $typeId): BlockStateSchemaLightableTestBlock => new BlockStateSchemaLightableTestBlock(new BlockIdentifier($typeId)),
        )->lightable("customies_test:lit")
            ->clientStateOrder([
                ["customies_test:lit" => false],
                ["customies_test:lit" => true],
            ]);
        $definition = $schema->definition(BlockPalette::fullCube("customies_test:lightable_block"));
        $serializeState = $definition->serializeState;
        $deserializeState = $definition->deserializeState;
        self::assertNotNull($serializeState);
        self::assertNotNull($deserializeState);

        $block = new BlockStateSchemaLightableTestBlock(new BlockIdentifier(5001));
        $block->setLit();
        $state = $serializeState($block);
        self::assertInstanceOf(ByteTag::class, $state->getState("customies_test:lit"));
        self::assertSame(1, $state->getState("customies_test:lit")->getValue());

        $restored = $deserializeState(5001, new BlockStateReader($state));
        self::assertInstanceOf(BlockStateSchemaLightableTestBlock::class, $restored);
        self::assertTrue($restored->isLit());
    }

    public function testLightableRejectsBlocksWithoutTheInterfaceDuringStateSerialization(): void
    {
        $definition = BlockStateSchema::create(
            "customies_test:not_lightable",
            BlockStateSchemaTestBlock::class,
            static fn(int $typeId): BlockStateSchemaTestBlock => new BlockStateSchemaTestBlock(new BlockIdentifier($typeId)),
        )->lightable("customies_test:lit")
            ->clientStateOrder([
                ["customies_test:lit" => false],
                ["customies_test:lit" => true],
            ])
            ->definition(BlockPalette::fullCube("customies_test:not_lightable"));
        $serializeState = $definition->serializeState ?? throw new \LogicException("Lightable schema did not define a state serializer");

        $this->expectException(InvalidArgumentException::class);
        $serializeState(new BlockStateSchemaTestBlock(new BlockIdentifier(5000)));
    }

    public function testIntegerBackedEnumWritesAndReadsIntegerStateTags(): void
    {
        $property = BlockStateProperty::backedEnum(
            self::LEVEL_PROPERTY,
            BlockStateSchemaTestLevel::cases(),
            static fn(BlockStateSchemaTestBlock $block): BlockStateSchemaTestLevel => BlockStateSchemaTestLevel::from($block->getLevel()),
            static function (BlockStateSchemaTestBlock $block, BlockStateSchemaTestLevel $value): void {
                $block->setLevel($value->value);
            },
        );
        $block = new BlockStateSchemaTestBlock(new BlockIdentifier(5000), level: 1);
        $tag = $property->serialize($block);

        self::assertInstanceOf(IntTag::class, $tag);
        self::assertSame(BlockStateSchemaTestLevel::HIGH->value, $tag->getValue());
        $paletteValues = $property->paletteValues();
        self::assertInstanceOf(IntTag::class, $paletteValues[0]);
        self::assertInstanceOf(IntTag::class, $paletteValues[1]);
        self::assertSame([0, 1], [$paletteValues[0]->getValue(), $paletteValues[1]->getValue()]);

        $reader = new BlockStateReader(BlockStateData::current(self::BLOCK_ID, [self::LEVEL_PROPERTY => new IntTag(0)]));
        $property->deserialize($block, $reader);
        self::assertSame(0, $block->getLevel());
        $reader->checkUnreadProperties();
    }

    public function testIntegerBackedEnumRejectsValuesOutsideNbtIntRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockStateProperty::backedEnum(
            self::LEVEL_PROPERTY,
            [BlockStateSchemaOutOfRangeLevel::ABOVE_NBT_RANGE],
            static fn(BlockStateSchemaTestBlock $block): BlockStateSchemaOutOfRangeLevel => BlockStateSchemaOutOfRangeLevel::ABOVE_NBT_RANGE,
            static function (BlockStateSchemaTestBlock $block, BlockStateSchemaOutOfRangeLevel $value): void {},
        );
    }

    public function testBackedEnumRejectsUnknownDeserializedValues(): void
    {
        $property = BlockStateProperty::backedEnum(
            self::LEVEL_PROPERTY,
            BlockStateSchemaTestLevel::cases(),
            static fn(BlockStateSchemaTestBlock $block): BlockStateSchemaTestLevel => BlockStateSchemaTestLevel::from($block->getLevel()),
            static function (BlockStateSchemaTestBlock $block, BlockStateSchemaTestLevel $value): void {
                $block->setLevel($value->value);
            },
        );

        $this->expectException(InvalidArgumentException::class);
        $property->deserialize(
            new BlockStateSchemaTestBlock(new BlockIdentifier(5000)),
            new BlockStateReader(BlockStateData::current(self::BLOCK_ID, [self::LEVEL_PROPERTY => new IntTag(2)])),
        );
    }

    public function testBackedEnumRejectsCasesOutsideDeclaredValues(): void
    {
        $property = BlockStateProperty::backedEnum(
            self::MODE_PROPERTY,
            [BlockStateSchemaTestMode::CALM],
            static fn(BlockStateSchemaTestBlock $block): BlockStateSchemaTestMode => $block->getMode(),
            static function (BlockStateSchemaTestBlock $block, BlockStateSchemaTestMode $value): void {
                $block->setMode($value);
            },
        );

        $this->expectException(InvalidArgumentException::class);
        $property->serialize(new BlockStateSchemaTestBlock(
            new BlockIdentifier(5000),
            mode: BlockStateSchemaTestMode::CHARGED,
        ));
    }

    public function testRejectsEmptyAndRepeatedEnumValues(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockStateSchema::create(self::BLOCK_ID, BlockStateSchemaTestBlock::class, static fn(int $typeId): BlockStateSchemaTestBlock => new BlockStateSchemaTestBlock(new BlockIdentifier($typeId)))
            ->integer(self::LEVEL_PROPERTY, [], static fn(BlockStateSchemaTestBlock $block): int => $block->getLevel(), static function (BlockStateSchemaTestBlock $block, int $value): void {
                $block->setLevel($value);
            });
    }

    public function testIntegerStatePropertyRejectsValuesAboveNbtIntRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockStateProperty::integer(
            self::LEVEL_PROPERTY,
            [2147483648],
            static fn(BlockStateSchemaTestBlock $block): int => $block->getLevel(),
            static function (BlockStateSchemaTestBlock $block, int $value): void {
                $block->setLevel($value);
            },
        );
    }

    public function testIntegerStatePropertyRejectsValuesBelowNbtIntRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockStateProperty::integer(
            self::LEVEL_PROPERTY,
            [-2147483649],
            static fn(BlockStateSchemaTestBlock $block): int => $block->getLevel(),
            static function (BlockStateSchemaTestBlock $block, int $value): void {
                $block->setLevel($value);
            },
        );
    }

    /** @return BlockStateSchema<BlockStateSchemaTestBlock> */
    private function schema(): BlockStateSchema
    {
        return BlockStateSchema::create(
            self::BLOCK_ID,
            BlockStateSchemaTestBlock::class,
            static fn(int $typeId): BlockStateSchemaTestBlock => new BlockStateSchemaTestBlock(new BlockIdentifier($typeId)),
        )->boolean(
            self::ENABLED_PROPERTY,
            static fn(BlockStateSchemaTestBlock $block): bool => $block->isEnabled(),
            static function (BlockStateSchemaTestBlock $block, bool $value): void {
                $block->setEnabled($value);
            },
        )->integer(
            self::LEVEL_PROPERTY,
            [0, 1],
            static fn(BlockStateSchemaTestBlock $block): int => $block->getLevel(),
            static function (BlockStateSchemaTestBlock $block, int $value): void {
                $block->setLevel($value);
            },
        )->backedEnum(
            self::MODE_PROPERTY,
            BlockStateSchemaTestMode::cases(),
            static fn(BlockStateSchemaTestBlock $block): BlockStateSchemaTestMode => $block->getMode(),
            static function (BlockStateSchemaTestBlock $block, BlockStateSchemaTestMode $value): void {
                $block->setMode($value);
            },
        )->clientStateOrder($this->allStates());
    }

    /** @return list<array<string, bool|int|BlockStateSchemaTestMode>> */
    private function allStates(): array
    {
        $states = [];
        foreach ([false, true] as $enabled) {
            foreach ([0, 1] as $level) {
                foreach (BlockStateSchemaTestMode::cases() as $mode) {
                    $states[] = [
                        self::ENABLED_PROPERTY => $enabled,
                        self::LEVEL_PROPERTY => $level,
                        self::MODE_PROPERTY => $mode,
                    ];
                }
            }
        }
        return $states;
    }
}
