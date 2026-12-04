<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Item;

use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Item;

final class CreativeInventoryInfo
{
    /**
     * @param string|null $groupName Bedrock group key, such as a vanilla group key or a shared custom group key.
     */
    public function __construct(
        public readonly CreativeCategory $category,
        public readonly ?string $groupName = null,
        public readonly ?Item $groupIcon = null,
    ) {
        if ($groupName !== null && trim($groupName) === "") {
            throw new \InvalidArgumentException("Creative group name cannot be empty");
        }
        if ($groupName === null && $groupIcon !== null) {
            throw new \InvalidArgumentException("A creative group icon requires a group name");
        }
    }
}
