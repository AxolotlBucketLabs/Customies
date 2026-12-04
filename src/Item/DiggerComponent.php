<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Item;

use InvalidArgumentException;
use pocketmine\nbt\NBT;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\ListTag;

final readonly class DiggerComponent
{
    /** @var list<DiggerDestroySpeed> */
    public array $destroySpeeds;

    /** @param array<array-key, mixed> $destroySpeeds */
    public function __construct(
        array $destroySpeeds,
        public bool $useEfficiency = true,
    ) {
        if ($destroySpeeds === [] || !array_is_list($destroySpeeds)) {
            throw new InvalidArgumentException("Digger destroy speeds must be a non-empty list");
        }
        $validatedSpeeds = [];
        foreach ($destroySpeeds as $destroySpeed) {
            if (!$destroySpeed instanceof DiggerDestroySpeed) {
                throw new InvalidArgumentException("Digger destroy speeds must contain DiggerDestroySpeed values");
            }
            $validatedSpeeds[] = $destroySpeed;
        }
        $this->destroySpeeds = $validatedSpeeds;
    }

    public function toTag(): CompoundTag
    {
        $destroySpeeds = [];
        foreach ($this->destroySpeeds as $destroySpeed) {
            $destroySpeeds[] = $destroySpeed->toTag();
        }

        return CompoundTag::create()
            ->setTag(ItemDataKey::USE_EFFICIENCY, new ByteTag($this->useEfficiency ? 1 : 0))
            ->setTag(ItemDataKey::DESTROY_SPEEDS, new ListTag($destroySpeeds, NBT::TAG_Compound));
    }
}
