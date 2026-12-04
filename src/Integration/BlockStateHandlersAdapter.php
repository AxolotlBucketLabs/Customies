<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Integration;

use pocketmine\block\Block;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\item\StringToItemParser;
use pocketmine\world\format\io\GlobalBlockStateHandlers;

final class BlockStateHandlersAdapter
{
    public function assertRegistrationAvailable(Block $prototype, string $identifier, int $blockTypeId): void
    {
        $runtimeSerializer = GlobalBlockStateHandlers::getSerializer();
        $runtimeDeserializer = GlobalBlockStateHandlers::getDeserializer();
        if ($runtimeSerializer->isRegistered($prototype)) {
            throw new \InvalidArgumentException("A block state serializer is already registered for type ID $blockTypeId");
        }
        if ($runtimeDeserializer->getDeserializerForId($identifier) !== null) {
            throw new \InvalidArgumentException("A block state deserializer is already registered for $identifier");
        }
        if (StringToItemParser::getInstance()->parse($identifier) !== null) {
            throw new \InvalidArgumentException("A block item parser entry is already registered for $identifier");
        }
    }

    /**
     * @param \Closure(Block) : BlockStateData $serializeState
     * @param \Closure(int, BlockStateReader) : Block $deserializeState
     */
    public function register(
        Block $prototype,
        int $blockTypeId,
        string $identifier,
        \Closure $serializeState,
        \Closure $deserializeState,
    ): void {
        GlobalBlockStateHandlers::getSerializer()->map($prototype, $serializeState);
        GlobalBlockStateHandlers::getDeserializer()->map(
            $identifier,
            static fn(BlockStateReader $reader): Block => $deserializeState($blockTypeId, $reader),
        );
        StringToItemParser::getInstance()->registerBlock($identifier, static fn(string $input): Block => clone $prototype);
    }
}
