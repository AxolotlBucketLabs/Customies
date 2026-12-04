<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\integration;

use pocketmine\data\bedrock\item\BlockItemIdMap;

final class BlockItemIdMapAdapter
{
    public function assertAvailable(string $identifier): void
    {
        $map = BlockItemIdMap::getInstance();
        $blockToItem = AxolotlInternalProperties::readArray($map, "blockToItemId");
        $itemToBlock = AxolotlInternalProperties::readArray($map, "itemToBlockId");
        if (isset($blockToItem[$identifier]) || isset($itemToBlock[$identifier])) {
            throw new \InvalidArgumentException("Block item mapping for $identifier already exists");
        }
    }

    public function register(string $identifier): void
    {
        $this->assertAvailable($identifier);
        $map = BlockItemIdMap::getInstance();
        $blockToItem = AxolotlInternalProperties::readArray($map, "blockToItemId");
        $itemToBlock = AxolotlInternalProperties::readArray($map, "itemToBlockId");

        $blockToItem[$identifier] = $identifier;
        $itemToBlock[$identifier] = $identifier;
        AxolotlInternalProperties::writeArray($map, "blockToItemId", $blockToItem);
        AxolotlInternalProperties::writeArray($map, "itemToBlockId", $itemToBlock);
    }
}
