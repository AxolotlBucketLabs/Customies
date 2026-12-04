<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\integration;

use AxolotlBucketLabs\Customies\internal\BlockResultValidator;
use pmmp\thread\ThreadSafeArray;
use pocketmine\block\Block;
use pocketmine\block\RuntimeBlockStateRegistry;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\network\mcpe\protocol\serializer\NetworkNbtSerializer;
use pocketmine\scheduler\AsyncTask;
use pocketmine\world\format\io\GlobalBlockStateHandlers;

use function count;
use function is_int;
use function is_string;

final class RegisterCustomBlocksTask extends AsyncTask
{
    private ThreadSafeArray $identifiers;
    private ThreadSafeArray $typeIds;
    private ThreadSafeArray $factories;
    private ThreadSafeArray $serializers;
    private ThreadSafeArray $deserializers;
    private ThreadSafeArray $serializedStates;

    /**
     * @param list<WorkerBlockDefinition> $definitions
     */
    public function __construct(array $definitions)
    {
        $this->identifiers = new ThreadSafeArray();
        $this->typeIds = new ThreadSafeArray();
        $this->factories = new ThreadSafeArray();
        $this->serializers = new ThreadSafeArray();
        $this->deserializers = new ThreadSafeArray();
        $this->serializedStates = new ThreadSafeArray();
        foreach ($definitions as $index => $definition) {
            $this->identifiers[$index] = $definition->identifier;
            $this->typeIds[$index] = $definition->typeId;
            $this->factories[$index] = $definition->factory;
            $this->serializers[$index] = $definition->serializer;
            $this->deserializers[$index] = $definition->deserializer;
            $states = new ThreadSafeArray();
            foreach ($definition->serializedNetworkStates as $stateIndex => $serializedState) {
                $states[$stateIndex] = $serializedState;
            }
            $this->serializedStates[$index] = $states;
        }
    }

    public function onRun(): void
    {
        if (count($this->identifiers) === 0) {
            return;
        }

        TypeConverter::getInstance();
        $networkStates = [];
        $nbtSerializer = new NetworkNbtSerializer();
        foreach ($this->identifiers as $index => $identifier) {
            $typeId = $this->typeIds[$index] ?? null;
            $factory = $this->factories[$index] ?? null;
            $serializer = $this->serializers[$index] ?? null;
            $deserializer = $this->deserializers[$index] ?? null;
            $serializedStates = $this->serializedStates[$index] ?? null;
            if (!is_string($identifier) || !is_int($typeId) || !$factory instanceof \Closure || !$serializer instanceof \Closure || !$deserializer instanceof \Closure || !$serializedStates instanceof ThreadSafeArray) {
                throw new \UnexpectedValueException("Worker block registration data is incomplete");
            }

            $prototype = BlockResultValidator::assertBlock(
                $factory($typeId),
                $typeId,
                "Worker block factory for $identifier returned an invalid block",
                unexpectedValue: true,
            );
            RuntimeBlockStateRegistry::getInstance()->register($prototype);
            GlobalBlockStateHandlers::getSerializer()->map($prototype, $serializer);
            GlobalBlockStateHandlers::getDeserializer()->map($identifier, static function (BlockStateReader $reader) use ($deserializer, $typeId, $identifier): Block {
                return BlockResultValidator::assertBlock(
                    $deserializer($typeId, $reader),
                    $typeId,
                    "Worker block deserializer for $identifier returned an invalid block",
                    unexpectedValue: true,
                );
            });

            foreach ($serializedStates as $meta => $serializedState) {
                if (!is_int($meta) || !is_string($serializedState)) {
                    throw new \UnexpectedValueException("Worker block state data is invalid");
                }
                $state = BlockStateData::fromNbt($nbtSerializer->read($serializedState)->mustGetCompoundTag());
                $networkStates[] = [$state, $meta];
            }
        }

        BlockStateDictionaryAdapter::registerWorkerStates($networkStates);
    }
}
