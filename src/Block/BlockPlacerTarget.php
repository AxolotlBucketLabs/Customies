<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use AxolotlBucketLabs\Customies\Identifier;
use AxolotlBucketLabs\Customies\Item\ItemDataKey;
use AxolotlBucketLabs\Customies\Internal\NbtTagRange;
use BackedEnum;
use InvalidArgumentException;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\tag\StringTag;

/**
 * A typed entry for the block placer component's use_on list.
 */
final readonly class BlockPlacerTarget
{
    /** @param array<string, bool|int|string> $states */
    private function __construct(
        private string $name,
        private array $states,
        private string $tags,
    ) {}

    public static function block(string $identifier): self
    {
        Identifier::assertValid($identifier, allowVanillaNamespace: true);
        return new self($identifier, [], "");
    }

    /**
     * @param array<string, bool|int|string|BackedEnum> $states
     */
    public static function withStates(string $identifier, array $states): self
    {
        Identifier::assertValid($identifier, allowVanillaNamespace: true);
        if ($states === []) {
            throw new InvalidArgumentException("Block placer state filters must contain at least one state");
        }

        $normalizedStates = [];
        foreach ($states as $name => $value) {
            $stateName = self::normalizeStateName($name);
            $normalizedStates[$stateName] = self::normalizeStateValue($value, $stateName);
        }

        return new self($identifier, $normalizedStates, "");
    }

    public static function matchingTags(string $expression): self
    {
        if (trim($expression) === "") {
            throw new InvalidArgumentException("Block placer tag expressions cannot be empty");
        }
        return new self("", [], $expression);
    }

    public function toTag(): CompoundTag
    {
        $states = new CompoundTag();
        foreach ($this->states as $name => $value) {
            $states->setTag($name, match (true) {
                is_bool($value) => new ByteTag($value ? 1 : 0),
                is_int($value) => new IntTag($value),
                default => new StringTag($value),
            });
        }

        return CompoundTag::create()
            ->setString(ItemDataKey::NAME, $this->name)
            ->setTag(ItemDataKey::STATES, $states)
            ->setString(ItemDataKey::TAGS, $this->tags);
    }

    private static function normalizeStateName(mixed $name): string
    {
        if (!is_string($name) || trim($name) === "") {
            throw new InvalidArgumentException("Block placer state names must be non-empty strings");
        }
        return $name;
    }

    private static function normalizeStateValue(mixed $value, string $name): bool|int|string
    {
        if ($value instanceof BackedEnum) {
            $value = $value->value;
        }
        if (!is_bool($value) && !is_int($value) && !is_string($value)) {
            throw new InvalidArgumentException("Block placer state values must be booleans, integers, strings, or backed enums");
        }
        if (is_int($value)) {
            NbtTagRange::assertInt($value, "Block placer state $name");
        }
        return $value;
    }
}
