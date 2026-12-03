<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Integration;

use pocketmine\block\RuntimeBlockStateRegistry;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\network\mcpe\convert\BlockStateDictionaryEntry;
use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\scheduler\AsyncTask;
use pmmp\thread\ThreadSafeArray;
use pocketmine\world\format\io\GlobalBlockStateHandlers;

final class WorkerBlockRegistrationProbeTask extends AsyncTask
{
    /** @phpstan-var ThreadSafeArray<int, int> */
    private ThreadSafeArray $stateIds;

    /**
     * @param list<int> $stateIds
     */
    public function __construct(
        private int $typeId,
        array $stateIds,
        private string $identifier,
        private ?string $stateProperty,
    ) {
        $this->stateIds = new ThreadSafeArray();
        foreach ($stateIds as $index => $stateId) {
            $this->stateIds[$index] = $stateId;
        }
    }

    public function onRun(): void
    {
        $registeredStates = [];
        foreach (RuntimeBlockStateRegistry::getInstance()->getAllKnownStates() as $block) {
            if ($block->getTypeId() === $this->typeId) {
                $registeredStates[$block->getStateId()] = true;
            }
        }
        if (count($registeredStates) !== count($this->stateIds)) {
            throw new \LogicException("Worker did not register custom block runtime states");
        }

        $serializer = GlobalBlockStateHandlers::getSerializer();
        $deserializer = GlobalBlockStateHandlers::getDeserializer();
        $translator = TypeConverter::getInstance()->getBlockTranslator();
        $dictionary = $translator->getBlockStateDictionary();
        foreach ($this->stateIds as $meta => $stateId) {
            $stateProperties = $this->stateProperty !== null ? [$this->stateProperty => new ByteTag($meta)] : [];
            $state = BlockStateData::current($this->identifier, $stateProperties);
            $serialized = $serializer->serialize($stateId);
            $restored = $deserializer->deserialize($state);
            if (!$serialized->toNbt()->equals($state->toNbt()) || $restored !== $stateId) {
                throw new \LogicException("Worker custom block persistence handlers were not registered for metadata $meta");
            }

            $networkId = $translator->internalIdToNetworkId($stateId);
            if ($dictionary->lookupStateIdFromData($serialized) !== $networkId || $dictionary->getMetaFromStateId($networkId) !== $meta) {
                throw new \LogicException("Worker custom block network state mapping is inconsistent for metadata $meta");
            }
            $networkState = $dictionary->generateDataFromStateId($networkId);
            if ($networkState === null || !$networkState->toNbt()->equals($serialized->toNbt()) || BlockStateDictionaryEntry::encodeStateProperties($networkState->getStates()) !== BlockStateDictionaryEntry::encodeStateProperties($serialized->getStates())) {
                throw new \LogicException("Worker custom block network state did not round trip for metadata $meta");
            }
        }
        $this->setResult(true);
    }
}
