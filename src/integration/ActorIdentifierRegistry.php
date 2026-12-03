<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\integration;

use pocketmine\network\mcpe\cache\StaticPacketCache;
use pocketmine\network\mcpe\protocol\AvailableActorIdentifiersPacket;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\IntTag;
use pocketmine\nbt\tag\StringTag;

use function ksort;
use function max;

use const SORT_STRING;

final class ActorIdentifierRegistry
{
    /** @var array<string, ?string> */
    private array $identifiers = [];

    /** @var array<string, true> */
    private array $vanillaIdentifiers = [];

    public function __construct()
    {
        $packet = StaticPacketCache::getInstance()->getAvailableActorIdentifiers();
        $list = $packet->identifiers->getRoot()->getListTag("idlist");
        if ($list === null) {
            throw new \LogicException("Vanilla actor identifier data does not contain an idlist");
        }
        foreach ($list as $entry) {
            if ($entry instanceof CompoundTag) {
                $this->vanillaIdentifiers[$entry->getString("id", "")] = true;
            }
        }
    }

    public function assertAvailable(string $identifier): void
    {
        if (isset($this->vanillaIdentifiers[$identifier]) || isset($this->identifiers[$identifier])) {
            throw new \InvalidArgumentException("Actor identifier $identifier is already registered");
        }
    }

    public function register(string $identifier, ?string $behaviorIdentifier): void
    {
        $this->assertAvailable($identifier);
        $this->identifiers[$identifier] = $behaviorIdentifier;
    }

    public function appendToPacket(AvailableActorIdentifiersPacket $packet): AvailableActorIdentifiersPacket
    {
        if ($this->identifiers === []) {
            return $packet;
        }
        $root = clone $packet->identifiers->getRoot();
        $list = $root->getListTag("idlist");
        if ($list === null) {
            throw new \LogicException("Actor identifier packet does not contain an idlist");
        }
        $list = clone $list;
        $nextRuntimeId = 0;
        $existingIdentifiers = [];
        foreach ($list as $entry) {
            if ($entry instanceof CompoundTag) {
                $existingIdentifier = $entry->getString("id", "");
                if (isset($existingIdentifiers[$existingIdentifier])) {
                    throw new \LogicException("Actor identifier packet contains duplicate identifier $existingIdentifier");
                }
                $existingIdentifiers[$existingIdentifier] = true;
                $nextRuntimeId = max($nextRuntimeId, $entry->getInt("rid", 0));
            }
        }
        $identifiers = $this->identifiers;
        ksort($identifiers, SORT_STRING);
        foreach ($identifiers as $identifier => $behaviorIdentifier) {
            if (isset($existingIdentifiers[$identifier])) {
                throw new \LogicException("Actor identifier $identifier is already present in the outgoing packet");
            }
            $list->push(CompoundTag::create()
                ->setTag("bid", new StringTag($behaviorIdentifier ?? ""))
                ->setTag("hasspawnegg", new ByteTag(0))
                ->setTag("id", new StringTag($identifier))
                ->setTag("rid", new IntTag(++$nextRuntimeId))
                ->setTag("summonable", new ByteTag(1)));
            $existingIdentifiers[$identifier] = true;
        }
        $root->setTag("idlist", $list);
        return AvailableActorIdentifiersPacket::create(new CacheableNbt($root));
    }
}
