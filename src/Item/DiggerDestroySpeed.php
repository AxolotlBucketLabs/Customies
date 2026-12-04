<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Item;

use AxolotlBucketLabs\Customies\Identifier;
use InvalidArgumentException;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\StringTag;

use function array_is_list;
use function implode;
use function is_string;
use function strpbrk;
use function trim;

final readonly class DiggerDestroySpeed
{
    private function __construct(
        private string $blockName,
        private ?string $blockTagsQuery,
        public int $speed,
    ) {}

    public static function forBlock(string $blockName, int $speed): self
    {
        if (trim($blockName) === "") {
            throw new InvalidArgumentException("Digger block name cannot be empty");
        }
        Identifier::assertValid($blockName, allowVanillaNamespace: true);
        self::validateSpeed($speed);
        return new self($blockName, null, $speed);
    }

    /** @param array<array-key, mixed> $tags */
    public static function matchingTags(array $tags, int $speed): self
    {
        if ($tags === [] || !array_is_list($tags)) {
            throw new InvalidArgumentException("Digger block tags must be a non-empty list");
        }
        foreach ($tags as $tag) {
            if (!is_string($tag) || trim($tag) === "" || strpbrk($tag, "'\\") !== false) {
                throw new InvalidArgumentException("Digger block tags must be non-empty and cannot contain quotes or backslashes");
            }
        }
        return self::matchingQuery("query.any_tag('" . implode("', '", $tags) . "')", $speed);
    }

    public static function matchingQuery(string $query, int $speed): self
    {
        if (trim($query) === "") {
            throw new InvalidArgumentException("Digger block tag query cannot be empty");
        }
        self::validateSpeed($speed);
        return new self("", $query, $speed);
    }

    public function toTag(): CompoundTag
    {
        $destroySpeed = CompoundTag::create();
        if ($this->blockTagsQuery === null) {
            $destroySpeed->setTag(ItemDataKey::BLOCK, new StringTag($this->blockName));
        } else {
            $destroySpeed->setTag(ItemDataKey::BLOCK, CompoundTag::create()->setString(ItemDataKey::TAGS, $this->blockTagsQuery));
        }
        return $destroySpeed->setInt(ItemDataKey::SPEED, $this->speed);
    }

    private static function validateSpeed(int $speed): void
    {
        if ($speed < 0) {
            throw new InvalidArgumentException("Digger block speed must be non-negative");
        }
    }
}
