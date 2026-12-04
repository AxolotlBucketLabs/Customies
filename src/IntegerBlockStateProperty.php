<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use InvalidArgumentException;
use pocketmine\block\Block;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\nbt\tag\Tag;

/**
 * @template TBlock of Block
 * @extends BlockStateProperty<TBlock>
 */
final class IntegerBlockStateProperty extends BlockStateProperty
{
    private const MIN_NBT_INT = -0x80000000;
    private const MAX_NBT_INT = 0x7fffffff;

    /**
     * @param array<array-key, int> $values
     * @return non-empty-list<int>
     */
    private static function validateValues(array $values): array
    {
        if ($values === [] || !array_is_list($values) || count(array_unique($values, SORT_REGULAR)) !== count($values)) {
            throw new InvalidArgumentException("Integer block state values must be a nonempty list without duplicates");
        }
        foreach ($values as $value) {
            if ($value < self::MIN_NBT_INT || $value > self::MAX_NBT_INT) {
                throw new InvalidArgumentException("Integer block state values must fit signed NBT Int tags");
            }
        }
        return $values;
    }

    /**
     * @param array<array-key, int> $values
     * @param \Closure(TBlock) : int $read
     * @param \Closure(TBlock, int) : void $write
     */
    public function __construct(string $name, array $values, \Closure $read, \Closure $write)
    {
        parent::__construct($name);
        $this->values = self::validateValues($values);
        $this->read = $read;
        $this->write = $write;
    }

    public function serialize(Block $block): Tag
    {
        return $this->tagFor(($this->read)($block));
    }

    public function deserialize(Block $block, BlockStateReader $reader): void
    {
        ($this->write)($block, $this->assertValue($reader->readInt($this->name)));
    }

    public function paletteValues(): array
    {
        return array_map(fn(int $value): Tag => $this->tagFor($value), $this->values);
    }

    public function tagFor(mixed $value): Tag
    {
        if (!is_int($value)) {
            throw new InvalidArgumentException("Block state property {$this->name} requires an integer value");
        }
        return new \pocketmine\nbt\tag\IntTag($this->assertValue($value));
    }

    private function assertValue(int $value): int
    {
        if (!in_array($value, $this->values, true)) {
            throw new InvalidArgumentException("Block state property {$this->name} does not allow value $value");
        }
        return $value;
    }

    /** @var non-empty-list<int> */
    private array $values;

    /** @var \Closure(TBlock) : int */
    private \Closure $read;

    /** @var \Closure(TBlock, int) : void */
    private \Closure $write;
}
