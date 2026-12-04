<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use AxolotlBucketLabs\Customies\Internal\NbtTagRange;
use InvalidArgumentException;
use pocketmine\block\Block;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\nbt\tag\Tag;

use function get_class;

/**
 * @template TBlock of Block
 * @template TEnum of \BackedEnum
 * @extends BlockStateProperty<TBlock>
 */
final class BackedEnumBlockStateProperty extends BlockStateProperty
{
    /** @var non-empty-list<TEnum> */
    private array $values;

    /** @var array<string, TEnum> */
    private array $valuesByBackingValue;

    private string $enumClass;

    private bool $integerBacked;

    /**
     * @param array<array-key, TEnum> $values
     * @param \Closure(TBlock) : TEnum $read
     * @param \Closure(TBlock, TEnum) : void $write
     */
    public function __construct(string $name, array $values, private \Closure $read, private \Closure $write)
    {
        parent::__construct($name);
        if ($values === [] || !array_is_list($values)) {
            throw new InvalidArgumentException("Backed enum block state values must be a nonempty list");
        }

        $firstValue = $values[0];
        $this->enumClass = get_class($firstValue);
        $this->integerBacked = is_int($firstValue->value);
        $validatedValues = [];
        $valuesByBackingValue = [];
        foreach ($values as $value) {
            if (get_class($value) !== $this->enumClass) {
                throw new InvalidArgumentException("Backed enum block state values must come from one enum class");
            }
            if (is_int($value->value)) {
                NbtTagRange::assertInt($value->value, "Integer-backed block state enum value");
            }

            $key = self::backingValueKey($value->value);
            if (isset($valuesByBackingValue[$key])) {
                throw new InvalidArgumentException("Backed enum block state values must be unique");
            }
            $validatedValues[] = $value;
            $valuesByBackingValue[$key] = $value;
        }

        $this->values = $validatedValues;
        $this->valuesByBackingValue = $valuesByBackingValue;
    }

    public function serialize(Block $block): Tag
    {
        return $this->tagFor(($this->read)($block));
    }

    public function deserialize(Block $block, BlockStateReader $reader): void
    {
        $backingValue = $this->integerBacked
            ? $reader->readInt($this->name)
            : $reader->readString($this->name);
        $value = $this->valuesByBackingValue[self::backingValueKey($backingValue)] ?? null;
        if ($value === null) {
            throw new InvalidArgumentException("Block state property {$this->name} does not allow value $backingValue");
        }
        ($this->write)($block, $value);
    }

    /** @return non-empty-list<Tag> */
    public function paletteValues(): array
    {
        $tags = [];
        foreach ($this->values as $value) {
            $tags[] = $this->tagFor($value);
        }
        return $tags;
    }

    public function tagFor(mixed $value): Tag
    {
        if (!$value instanceof \BackedEnum || get_class($value) !== $this->enumClass) {
            throw new InvalidArgumentException("Block state property {$this->name} requires {$this->enumClass}");
        }

        $allowedValue = $this->valuesByBackingValue[self::backingValueKey($value->value)] ?? null;
        if ($allowedValue !== $value) {
            throw new InvalidArgumentException("Block state property {$this->name} does not allow enum case {$value->name}");
        }

        return is_int($value->value) ? new IntTag($value->value) : new StringTag($value->value);
    }

    private static function backingValueKey(int|string $value): string
    {
        return is_int($value) ? "int:$value" : "string:$value";
    }
}
