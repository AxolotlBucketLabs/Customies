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
final class BooleanBlockStateProperty extends BlockStateProperty
{
    /**
     * @param \Closure(TBlock) : bool $read
     * @param \Closure(TBlock, bool) : void $write
     */
    public function __construct(string $name, private \Closure $read, private \Closure $write)
    {
        parent::__construct($name);
    }

    public function serialize(Block $block): Tag
    {
        return $this->tagFor(($this->read)($block));
    }

    public function deserialize(Block $block, BlockStateReader $reader): void
    {
        ($this->write)($block, $reader->readBool($this->name));
    }

    public function paletteValues(): array
    {
        return [$this->tagFor(false), $this->tagFor(true)];
    }

    public function tagFor(mixed $value): Tag
    {
        if (!is_bool($value)) {
            throw new InvalidArgumentException("Block state property {$this->name} requires a boolean value");
        }
        return new \pocketmine\nbt\tag\ByteTag($value ? 1 : 0);
    }
}
