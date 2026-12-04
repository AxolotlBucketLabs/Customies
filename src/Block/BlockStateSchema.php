<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Identifier;
use InvalidArgumentException;
use pocketmine\block\Block;
use pocketmine\block\utils\Lightable;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\nbt\tag\Tag;

use function class_parents;
use function get_class;
use function in_array;

/**
 * @template TBlock of Block
 */
final class BlockStateSchema
{
    /** @var list<BlockStateProperty<TBlock>> */
    private array $properties = [];

    /** @var array<array-key, mixed>|null */
    private ?array $clientStateOrder = null;

    /**
     * @param class-string<TBlock> $className
     * @param \Closure(int) : TBlock $factory
     */
    private function __construct(
        private string $identifier,
        private string $className,
        private \Closure $factory,
    ) {
        Identifier::assertValid($identifier);
    }

    /**
     * @template TNewBlock of Block
     * @param class-string<TNewBlock> $className
     * @param \Closure(int) : TNewBlock $factory
     * @return self<TNewBlock>
     */
    public static function create(string $identifier, string $className, \Closure $factory): self
    {
        return new self($identifier, $className, $factory);
    }

    /**
     * @param \Closure(TBlock) : bool $read
     * @param \Closure(TBlock, bool) : void $write
     * @return $this
     */
    public function boolean(string $name, \Closure $read, \Closure $write): self
    {
        return $this->addProperty(BlockStateProperty::boolean($name, $read, $write));
    }

    /**
     * Maps an Axolotl-MP Lightable block to a boolean state property.
     *
     * @return $this
     */
    public function lightable(string $name): self
    {
        return $this->boolean(
            $name,
            static function (Block $block) use ($name): bool {
                if (!$block instanceof Lightable) {
                    throw new InvalidArgumentException("Block state property $name requires a Lightable block");
                }
                return $block->isLit();
            },
            static function (Block $block, bool $lit) use ($name): void {
                if (!$block instanceof Lightable) {
                    throw new InvalidArgumentException("Block state property $name requires a Lightable block");
                }
                $block->setLit($lit);
            },
        );
    }

    /**
     * @param array<array-key, int> $values
     * @param \Closure(TBlock) : int $read
     * @param \Closure(TBlock, int) : void $write
     * @return $this
     */
    public function integer(string $name, array $values, \Closure $read, \Closure $write): self
    {
        return $this->addProperty(BlockStateProperty::integer($name, $values, $read, $write));
    }

    /**
     * @param array<array-key, string> $values
     * @param \Closure(TBlock) : string $read
     * @param \Closure(TBlock, string) : void $write
     * @return $this
     */
    public function string(string $name, array $values, \Closure $read, \Closure $write): self
    {
        return $this->addProperty(BlockStateProperty::string($name, $values, $read, $write));
    }

    /**
     * @template TEnum of \BackedEnum
     * @param array<array-key, TEnum> $values
     * @param \Closure(TBlock) : TEnum $read
     * @param \Closure(TBlock, TEnum) : void $write
     * @return $this
     */
    public function backedEnum(string $name, array $values, \Closure $read, \Closure $write): self
    {
        return $this->addProperty(BlockStateProperty::backedEnum($name, $values, $read, $write));
    }

    /**
     * Maps Axolotl-MP facing integers to the four Bedrock cardinal direction strings.
     *
     * @param \Closure(TBlock) : int $read
     * @param \Closure(TBlock, int) : void $write
     * @return $this
     */
    public function horizontalFacing(string $name, \Closure $read, \Closure $write): self
    {
        return $this->string(
            $name,
            [
                HorizontalFacingStateValue::NORTH,
                HorizontalFacingStateValue::EAST,
                HorizontalFacingStateValue::SOUTH,
                HorizontalFacingStateValue::WEST,
            ],
            static fn(Block $block): string => HorizontalFacingStateValue::fromNativeFacing($read($block)),
            static function (Block $block, string $value) use ($write): void {
                $write($block, HorizontalFacingStateValue::toNativeFacing($value));
            },
        );
    }

    /**
     * Maps Axolotl-MP facing integers to the six Bedrock facing values used by its classic facing mapping.
     *
     * @param \Closure(TBlock): int $read
     * @param \Closure(TBlock, int): void $write
     * @return $this
     */
    public function anyFacing(string $name, \Closure $read, \Closure $write): self
    {
        return $this->integer(
            $name,
            [
                AnyFacingStateValue::DOWN,
                AnyFacingStateValue::UP,
                AnyFacingStateValue::NORTH,
                AnyFacingStateValue::SOUTH,
                AnyFacingStateValue::WEST,
                AnyFacingStateValue::EAST,
            ],
            static fn(Block $block): int => AnyFacingStateValue::fromNativeFacing($read($block)),
            static function (Block $block, int $value) use ($write): void {
                $write($block, AnyFacingStateValue::toNativeFacing($value));
            },
        );
    }

    /**
     * Maps Axolotl-MP facing integers to the classic Bedrock values used when upward facing is excluded.
     *
     * @param \Closure(TBlock): int $read
     * @param \Closure(TBlock, int): void $write
     * @return $this
     */
    public function anyFacingExceptUp(string $name, \Closure $read, \Closure $write): self
    {
        return $this->integer(
            $name,
            [
                AnyFacingStateValue::DOWN,
                AnyFacingStateValue::NORTH,
                AnyFacingStateValue::SOUTH,
                AnyFacingStateValue::WEST,
                AnyFacingStateValue::EAST,
            ],
            static fn(Block $block): int => AnyFacingStateValue::fromNativeFacing($read($block)),
            static function (Block $block, int $value) use ($write): void {
                $write($block, AnyFacingStateValue::toNativeFacing($value));
            },
        );
    }

    /**
     * Lists the client-visible state combinations in client metadata order.
     *
     * @param array<array-key, mixed> $states
     * @return $this
     */
    public function clientStateOrder(array $states): self
    {
        if ($this->clientStateOrder !== null) {
            throw new InvalidArgumentException("Block state client order is already defined");
        }
        if (!array_is_list($states)) {
            throw new InvalidArgumentException("Block state client order must be a list");
        }
        $this->clientStateOrder = $states;
        return $this;
    }

    /**
     * @return BlockDefinition<TBlock>
     */
    public function definition(BlockPalette $palette, ?CreativeInventoryInfo $creativeInfo = null): BlockDefinition
    {
        if ($this->properties === []) {
            throw new InvalidArgumentException("A block state schema must define at least one property");
        }
        if ($this->clientStateOrder === null) {
            throw new InvalidArgumentException("A block state schema must define its client state order");
        }

        $paletteProperties = [];
        foreach ($this->properties as $property) {
            $paletteProperties[$property->name] = $property->paletteValues();
        }
        $palette = $palette->withStateProperties($paletteProperties);
        $clientStateOrder = $this->createClientStateOrder();

        return new BlockDefinition(
            identifier: $this->identifier,
            factory: $this->factory,
            palette: $palette,
            serializeState: function (Block $block): BlockStateData {
                $this->assertBlock($block);
                $states = [];
                foreach ($this->properties as $property) {
                    $states[$property->name] = $property->serialize($block);
                }
                return BlockStateData::current($this->identifier, $states);
            },
            deserializeState: function (int $typeId, BlockStateReader $reader): Block {
                $block = ($this->factory)($typeId);
                foreach ($this->properties as $property) {
                    $property->deserialize($block, $reader);
                }
                return $block;
            },
            clientStateOrder: $clientStateOrder,
            creativeInfo: $creativeInfo,
        );
    }

    /**
     * @param BlockStateProperty<TBlock> $property
     * @return $this
     */
    private function addProperty(BlockStateProperty $property): self
    {
        if ($this->clientStateOrder !== null) {
            throw new InvalidArgumentException("Block state properties cannot be added after client state order");
        }
        foreach ($this->properties as $existing) {
            if ($existing->name === $property->name) {
                throw new InvalidArgumentException("Block state property {$property->name} is already defined");
            }
        }
        $this->properties[] = $property;
        return $this;
    }

    /** @return list<BlockStateData> */
    private function createClientStateOrder(): array
    {
        $expectedPropertyNames = array_map(static fn(BlockStateProperty $property): string => $property->name, $this->properties);
        $states = [];
        $seenStates = [];
        foreach ($this->clientStateOrder ?? [] as $index => $stateValues) {
            if (!is_array($stateValues) || count($stateValues) !== count($expectedPropertyNames)) {
                throw new InvalidArgumentException("Client state {$index} must define every schema property exactly once");
            }
            foreach ($expectedPropertyNames as $propertyName) {
                if (!array_key_exists($propertyName, $stateValues)) {
                    throw new InvalidArgumentException("Client state {$index} is missing property $propertyName");
                }
            }
            foreach ($stateValues as $propertyName => $_) {
                if (!in_array($propertyName, $expectedPropertyNames, true)) {
                    throw new InvalidArgumentException("Client state {$index} contains undeclared property $propertyName");
                }
            }

            $stateTags = [];
            $stateKey = [];
            foreach ($this->properties as $property) {
                $value = $stateValues[$property->name];
                $stateTags[$property->name] = $property->tagFor($value);
                $stateKey[$property->name] = $value;
            }
            $encodedStateKey = serialize($stateKey);
            if (isset($seenStates[$encodedStateKey])) {
                throw new InvalidArgumentException("Client state order contains a duplicate state combination");
            }
            $seenStates[$encodedStateKey] = true;
            $states[] = BlockStateData::current($this->identifier, $stateTags);
        }

        $expectedStateCount = 1;
        foreach ($this->properties as $property) {
            $expectedStateCount *= count($property->paletteValues());
        }
        if (count($states) !== $expectedStateCount) {
            throw new InvalidArgumentException("Client state order must include every declared state combination exactly once");
        }
        return $states;
    }

    /** @phpstan-assert TBlock $block */
    private function assertBlock(mixed $block): void
    {
        if (!$block instanceof Block) {
            throw new InvalidArgumentException("Block state schema for {$this->identifier} requires {$this->className}");
        }

        $parentClasses = class_parents($block);
        if (get_class($block) !== $this->className && !in_array($this->className, $parentClasses, true)) {
            throw new InvalidArgumentException("Block state schema for {$this->identifier} requires {$this->className}");
        }
    }
}
