<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\integration;

use pocketmine\event\Listener;
use pocketmine\event\server\DataPacketSendEvent;
use pocketmine\network\mcpe\protocol\AvailableActorIdentifiersPacket;
use pocketmine\network\mcpe\protocol\ItemRegistryPacket;
use pocketmine\network\mcpe\protocol\ResourcePackStackPacket;
use pocketmine\network\mcpe\protocol\StartGamePacket;
use pocketmine\network\mcpe\protocol\types\Experiments;

use function is_string;

final class ContentPacketListener implements Listener
{
    private const DATA_DRIVEN_ITEMS_EXPERIMENT = "data_driven_items";

    public function __construct(private ContentRegistry $registry) {}

    public function onDataPacketSend(DataPacketSendEvent $event): void
    {
        $packets = $event->getPackets();
        $changed = false;
        foreach ($packets as $index => $packet) {
            if ($packet instanceof ResourcePackStackPacket) {
                $this->registry->closeRegistration();
                $packet->experiments = self::mergeExperiments($packet->experiments, $this->registry->hasDataDrivenContent());
            } elseif ($packet instanceof StartGamePacket) {
                $this->registry->closeRegistration();
                $packet->blockPalette = $this->registry->appendBlockPalette($packet->blockPalette);
                $packet->levelSettings->experiments = self::mergeExperiments($packet->levelSettings->experiments, $this->registry->hasDataDrivenContent());
            } elseif ($packet instanceof AvailableActorIdentifiersPacket) {
                $this->registry->closeRegistration();
                $packets[$index] = $this->registry->appendActorIdentifiers($packet);
                $changed = $changed || $packets[$index] !== $packet;
            } elseif ($packet instanceof ItemRegistryPacket) {
                $this->registry->closeRegistration();
            }
        }
        if ($changed) {
            $event->setPackets($packets);
        }
    }

    private static function mergeExperiments(Experiments $experiments, bool $requiresDataDrivenItems): Experiments
    {
        if (!$requiresDataDrivenItems) {
            return $experiments;
        }
        $enabled = [];
        foreach ($experiments->getExperiments() as $name => $isEnabled) {
            if (!is_string($name)) {
                throw new \UnexpectedValueException("Experiment names must be strings");
            }
            $enabled[$name] = $isEnabled;
        }
        $enabled[self::DATA_DRIVEN_ITEMS_EXPERIMENT] = true;
        return new Experiments($enabled, true);
    }
}
