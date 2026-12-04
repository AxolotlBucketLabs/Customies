<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use InvalidArgumentException;
use pocketmine\block\Block;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\nbt\tag\Tag;

/**
 * @template TBlock of Block
 * @extends BlockStateProperty<TBlock>
 */
final class StringBlockStateProperty extends BlockStateProperty
{
    /**
     * @param array<array-key, string> $values
     * @param \Closure(TBlock) : string $read
     * @param \Closure(TBlock, string) : void $write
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
        ($this->write)($block, $this->assertValue($reader->readString($this->name)));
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
        if (!is_string($value)) {
            throw new InvalidArgumentException("Block state property {$this->name} requires a string value");
        }
        return new \pocketmine\nbt\tag\StringTag($this->assertValue($value));
    }

    private function assertValue(string $value): string
    {
        if (!in_array($value, $this->values, true)) {
            throw new InvalidArgumentException("Block state property {$this->name} does not allow value $value");
        }
        return $value;
    }

    /** @var non-empty-list<string> */
    private array $values;

    /** @var \Closure(TBlock) : string */
    private \Closure $read;

    /** @var \Closure(TBlock, string) : void */
    private \Closure $write;

    /**
     * @param array<array-key, string> $values
     * @return non-empty-list<string>
     */
    private static function validateValues(array $values): array
    {
        if ($values === [] || !array_is_list($values) || count(array_unique($values, SORT_STRING)) !== count($values)) {
            throw new InvalidArgumentException("String block state values must be a nonempty list without duplicates");
        }
        return $values;
    }
}
