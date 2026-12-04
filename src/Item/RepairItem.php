<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Item;

use AxolotlBucketLabs\Customies\Identifier;
use InvalidArgumentException;
use pocketmine\nbt\NBT;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\nbt\tag\StringTag;

use function array_is_list;
use function in_array;
use function is_string;
use function trim;

final readonly class RepairItem
{
    /** @param non-empty-list<string> $itemNames */
    private function __construct(
        private array $itemNames,
        public string $repairAmountQuery,
    ) {}

    public static function forItem(string $itemName, string $repairAmountQuery): self
    {
        return self::forItems([$itemName], $repairAmountQuery);
    }

    /** @param array<array-key, mixed> $itemNames */
    public static function forItems(array $itemNames, string $repairAmountQuery): self
    {
        if ($itemNames === [] || !array_is_list($itemNames)) {
            throw new InvalidArgumentException("Repair item names must be a non-empty list of identifiers");
        }
        if (trim($repairAmountQuery) === "") {
            throw new InvalidArgumentException("Repair amount query cannot be empty");
        }

        $validatedItemNames = [];
        foreach ($itemNames as $itemName) {
            if (!is_string($itemName)) {
                throw new InvalidArgumentException("Repair item names must contain only identifiers");
            }
            Identifier::assertValid($itemName, allowVanillaNamespace: true);
            if (in_array($itemName, $validatedItemNames, true)) {
                throw new InvalidArgumentException("Repair item $itemName is already defined");
            }
            $validatedItemNames[] = $itemName;
        }

        return new self($validatedItemNames, $repairAmountQuery);
    }

    public function toTag(): CompoundTag
    {
        $itemTags = [];
        foreach ($this->itemNames as $itemName) {
            $itemTags[] = CompoundTag::create()->setTag(ItemDataKey::NAME, new StringTag($itemName));
        }

        return CompoundTag::create()
            ->setTag(ItemDataKey::ITEMS, new ListTag($itemTags, NBT::TAG_Compound))
            ->setTag(ItemDataKey::REPAIR_AMOUNT, new StringTag($this->repairAmountQuery));
    }
}
