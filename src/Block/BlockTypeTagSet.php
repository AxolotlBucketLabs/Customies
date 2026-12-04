<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use AxolotlBucketLabs\Customies\Identifier;
use InvalidArgumentException;

/**
 * An immutable, validated set of server-side block type tags for BlockTypeInfo.
 *
 * @see https://github.com/axolotl-pm/Axolotl-PM/blob/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd/src/block/BlockTypeInfo.php
 */
final class BlockTypeTagSet
{
    /**
     * @param list<string> $tags
     */
    private function __construct(private readonly array $tags) {}

    public static function of(string ...$tags): self
    {
        foreach ($tags as $tag) {
            Identifier::assertValid($tag, allowVanillaNamespace: true);
        }
        if (count(array_unique($tags)) !== count($tags)) {
            throw new InvalidArgumentException("Block type tags must be unique");
        }

        return new self(array_values($tags));
    }

    public function with(string ...$tags): self
    {
        $combined = $this->tags;
        foreach ($tags as $tag) {
            $combined[] = $tag;
        }

        return self::of(...$combined);
    }

    /**
     * @return list<string>
     */
    public function toArray(): array
    {
        return $this->tags;
    }
}
