<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests;

use AxolotlBucketLabs\Customies\BlockPalette;
use AxolotlBucketLabs\Customies\BlockPaletteKey;
use AxolotlBucketLabs\Customies\BlockStateSchema;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use pocketmine\block\Block;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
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
            [self::ENABLED_PROPERTY => false, self::LEVEL_PROPERTY => 0, self::MODE_PROPERTY => "calm"],
        ])->definition(BlockPalette::fullCube("customies_test:state_schema_block"));
    }

    public function testRejectsDuplicateStateProperty(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->schema()->boolean(self::ENABLED_PROPERTY, static fn(BlockStateSchemaTestBlock $block): bool => $block->isEnabled(), static function (BlockStateSchemaTestBlock $block, bool $value): void {
            $block->setEnabled($value);
        });
    }

    public function testRejectsEmptyAndRepeatedEnumValues(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BlockStateSchema::create(self::BLOCK_ID, BlockStateSchemaTestBlock::class, static fn(int $typeId): BlockStateSchemaTestBlock => new BlockStateSchemaTestBlock(new BlockIdentifier($typeId)))
            ->integer(self::LEVEL_PROPERTY, [], static fn(BlockStateSchemaTestBlock $block): int => $block->getLevel(), static function (BlockStateSchemaTestBlock $block, int $value): void {
                $block->setLevel($value);
            });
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
        )->string(
            self::MODE_PROPERTY,
            [BlockStateSchemaTestMode::CALM->value, BlockStateSchemaTestMode::CHARGED->value],
            static fn(BlockStateSchemaTestBlock $block): string => $block->getMode()->value,
            static function (BlockStateSchemaTestBlock $block, string $value): void {
                $block->setMode(BlockStateSchemaTestMode::from($value));
            },
        )->clientStateOrder($this->allStates());
    }

    /** @return list<array<string, bool|int|string>> */
    private function allStates(): array
    {
        $states = [];
        foreach ([false, true] as $enabled) {
            foreach ([0, 1] as $level) {
                foreach (["calm", "charged"] as $mode) {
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
