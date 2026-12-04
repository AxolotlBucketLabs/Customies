<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use AxolotlBucketLabs\Customies\Identifier;
use pocketmine\block\Block;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\nbt\tag\Tag;

/**
 * @template TBlock of Block
 */
abstract class BlockStateProperty
{
    public function __construct(public readonly string $name)
    {
        Identifier::assertValid($name, allowVanillaNamespace: true);
    }

    /**
     * @template TNewBlock of Block
     * @param \Closure(TNewBlock) : bool $read
     * @param \Closure(TNewBlock, bool) : void $write
     * @return self<TNewBlock>
     */
    public static function boolean(string $name, \Closure $read, \Closure $write): self
    {
        return new BooleanBlockStateProperty($name, $read, $write);
    }

    /**
     * @template TNewBlock of Block
     * @param array<array-key, int> $values
     * @param \Closure(TNewBlock) : int $read
     * @param \Closure(TNewBlock, int) : void $write
     * @return self<TNewBlock>
     */
    public static function integer(string $name, array $values, \Closure $read, \Closure $write): self
    {
        return new IntegerBlockStateProperty($name, $values, $read, $write);
    }

    /**
     * @template TNewBlock of Block
     * @param array<array-key, string> $values
     * @param \Closure(TNewBlock) : string $read
     * @param \Closure(TNewBlock, string) : void $write
     * @return self<TNewBlock>
     */
    public static function string(string $name, array $values, \Closure $read, \Closure $write): self
    {
        return new StringBlockStateProperty($name, $values, $read, $write);
    }

    /**
     * @template TNewBlock of Block
     * @template TEnum of \BackedEnum
     * @param array<array-key, TEnum> $values
     * @param \Closure(TNewBlock) : TEnum $read
     * @param \Closure(TNewBlock, TEnum) : void $write
     * @return self<TNewBlock>
     */
    public static function backedEnum(string $name, array $values, \Closure $read, \Closure $write): self
    {
        return new BackedEnumBlockStateProperty($name, $values, $read, $write);
    }

    /** @param TBlock $block */
    abstract public function serialize(Block $block): Tag;

    /** @param TBlock $block */
    abstract public function deserialize(Block $block, BlockStateReader $reader): void;

    /** @return list<Tag> */
    abstract public function paletteValues(): array;

    abstract public function tagFor(mixed $value): Tag;
}
