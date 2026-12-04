<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Integration;

use pocketmine\block\Block;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\nbt\TreeRoot;
use pocketmine\network\mcpe\protocol\serializer\NetworkNbtSerializer;

use function array_map;

final class WorkerBlockDefinition
{
    /** @var list<string> */
    public readonly array $serializedNetworkStates;

    /**
     * @param \Closure(int) : Block $factory
     * @param \Closure(Block) : BlockStateData $serializer
     * @param \Closure(int, BlockStateReader) : Block $deserializer
     * @param list<array{BlockStateData, int}> $networkStates
     */
    public function __construct(
        public readonly string $identifier,
        public readonly int $typeId,
        public readonly \Closure $factory,
        public readonly \Closure $serializer,
        public readonly \Closure $deserializer,
        array $networkStates,
    ) {
        $nbtSerializer = new NetworkNbtSerializer();
        $this->serializedNetworkStates = array_map(
            static fn(array $stateAndMeta): string => $nbtSerializer->write(new TreeRoot($stateAndMeta[0]->toNbt())),
            $networkStates,
        );
    }
}
