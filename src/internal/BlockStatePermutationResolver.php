<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\internal;

use Closure;
use InvalidArgumentException;
use pocketmine\block\Block;
use pocketmine\block\RuntimeBlockStateRegistry;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\network\mcpe\convert\BlockStateDictionaryEntry;

final class BlockStatePermutationResolver
{
    private const MAX_RUNTIME_BLOCK_STATES = 1 << Block::INTERNAL_STATE_DATA_BITS;

    private function __construct() {}

    /**
     * @param Closure(Block) : BlockStateData $serializeState
     * @param Closure(int, BlockStateReader) : Block $deserializeState
     * @param list<BlockStateData>|null $clientStateOrder
     * @return array{
     *     generatedStates: list<BlockStateData>,
     *     networkStates: list<array{BlockStateData, int}>
     * }
     */
    public static function resolve(
        string $identifier,
        Block $prototype,
        int $blockTypeId,
        Closure $serializeState,
        Closure $deserializeState,
        ?array $clientStateOrder,
    ): array {
        $runtimeRegistry = RuntimeBlockStateRegistry::getInstance();
        foreach ($runtimeRegistry->getAllKnownStates() as $registeredBlock) {
            if ($registeredBlock->getTypeId() === $blockTypeId) {
                throw new InvalidArgumentException("Block type ID $blockTypeId is already registered");
            }
        }

        $generatedStates = [];
        $stateIds = [];
        $stateKeys = [];
        foreach ($prototype->generateStatePermutations() as $permutation) {
            if (count($generatedStates) >= self::MAX_RUNTIME_BLOCK_STATES) {
                throw new InvalidArgumentException("Block $identifier has more states than Axolotl-MP's runtime state IDs can represent");
            }
            if ($permutation->getTypeId() !== $blockTypeId) {
                throw new InvalidArgumentException("Block state permutation changed its type ID");
            }
            $stateId = $permutation->getStateId();
            if (isset($stateIds[$stateId]) || $runtimeRegistry->hasStateId($stateId)) {
                throw new InvalidArgumentException("Block state ID $stateId is already registered");
            }
            $stateIds[$stateId] = true;
            $state = self::assertBlockStateData($serializeState($permutation), $identifier, "Block state serializer must return BlockStateData named $identifier");
            $key = BlockStateKey::encode($state);
            if (isset($stateKeys[$key])) {
                throw new InvalidArgumentException("Block state serializer produced duplicate state data for $identifier");
            }
            $reader = new BlockStateReader($state);
            $restored = BlockResultValidator::assertBlock($deserializeState($blockTypeId, $reader), $blockTypeId, "Block state deserializer must return the registered block type");
            if ($restored->getStateId() !== $permutation->getStateId()) {
                throw new InvalidArgumentException("Block state deserializer must restore the exact runtime state it received");
            }
            $reader->checkUnreadProperties();
            $roundTrip = self::assertBlockStateData($serializeState($restored), $identifier, "Block state serializer must return BlockStateData named $identifier");
            if (BlockStateDictionaryEntry::encodeStateProperties($roundTrip->getStates()) !== BlockStateDictionaryEntry::encodeStateProperties($state->getStates())) {
                throw new InvalidArgumentException("Block state serializer and deserializer do not round trip for $identifier");
            }
            $generatedStates[] = $state;
            $stateKeys[$key] = $state;
        }
        if ($generatedStates === []) {
            throw new InvalidArgumentException("Block $identifier produced no runtime state permutations");
        }
        if (!isset($stateIds[$prototype->getStateId()])) {
            throw new InvalidArgumentException("Block factory for $identifier must return one of its generated state permutations");
        }

        if ($clientStateOrder === null) {
            if (count($generatedStates) > 1) {
                throw new InvalidArgumentException("Block $identifier must provide its Bedrock client state order when it has multiple states");
            }
            $orderedStates = $generatedStates;
        } else {
            $orderedStates = BlockPaletteStateValidator::validateClientStateOrder($clientStateOrder, $identifier, $generatedStates, $stateKeys);
        }

        $networkStates = [];
        foreach ($orderedStates as $meta => $state) {
            $networkStates[] = [$state, $meta];
        }

        return [
            "generatedStates" => $generatedStates,
            "networkStates" => $networkStates,
        ];
    }

    private static function assertBlockStateData(mixed $value, string $identifier, string $message): BlockStateData
    {
        if (!$value instanceof BlockStateData || $value->getName() !== $identifier) {
            throw new InvalidArgumentException($message);
        }
        return $value;
    }
}
