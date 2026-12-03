<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomEntities;

use AxolotlBucketLabs\Customies\Customies;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;

final class CustomEntitiesPlugin extends PluginBase
{
    protected function onEnable(): void
    {
        $customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
        if (!$customies instanceof Customies) {
            throw new PluginException("CustomiesCustomEntities requires the Customies plugin");
        }
        EntityExampleContent::register($customies->getEntities(), $customies->getItems());
    }

    public function onCommand(CommandSender $sender, Command $command, string $label, array $args): bool
    {
        if ($command->getName() !== "customrobot") {
            return false;
        }
        if (!$sender instanceof Player) {
            $sender->sendMessage("Run this command in game.");
            return true;
        }
        (new RobotEntity($sender->getLocation(), serial: RobotEntity::SAMPLE_SERIAL))->spawnToAll();
        $sender->sendMessage("Spawned a sample robot.");
        return true;
    }
}
