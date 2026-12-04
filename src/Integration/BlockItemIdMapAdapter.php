<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Integration;

use pocketmine\data\bedrock\item\BlockItemIdMap;

final class BlockItemIdMapAdapter
{
    private const BLOCK_TO_ITEM_ID_MAP = "blockToItemId";
    private const ITEM_TO_BLOCK_ID_MAP = "itemToBlockId";

    public function assertAvailable(string $identifier): void
    {
        $map = BlockItemIdMap::getInstance();
        $blockToItem = AxolotlInternalProperties::readArray($map, self::BLOCK_TO_ITEM_ID_MAP);
        $itemToBlock = AxolotlInternalProperties::readArray($map, self::ITEM_TO_BLOCK_ID_MAP);
        if (isset($blockToItem[$identifier]) || isset($itemToBlock[$identifier])) {
            throw new \InvalidArgumentException("Block item mapping for $identifier already exists");
        }
    }

    public function register(string $identifier): void
    {
        $this->assertAvailable($identifier);
        $map = BlockItemIdMap::getInstance();
        $blockToItem = AxolotlInternalProperties::readArray($map, self::BLOCK_TO_ITEM_ID_MAP);
        $itemToBlock = AxolotlInternalProperties::readArray($map, self::ITEM_TO_BLOCK_ID_MAP);

        $blockToItem[$identifier] = $identifier;
        $itemToBlock[$identifier] = $identifier;
        AxolotlInternalProperties::writeArray($map, self::BLOCK_TO_ITEM_ID_MAP, $blockToItem);
        AxolotlInternalProperties::writeArray($map, self::ITEM_TO_BLOCK_ID_MAP, $itemToBlock);
    }
}
