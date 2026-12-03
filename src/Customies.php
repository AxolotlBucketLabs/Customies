<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use AxolotlBucketLabs\Customies\registry\BlockRegistry;
use AxolotlBucketLabs\Customies\registry\CreativeGroupRegistry;
use AxolotlBucketLabs\Customies\registry\EntityRegistry;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use AxolotlBucketLabs\Customies\integration\ContentPacketListener;
use AxolotlBucketLabs\Customies\integration\ContentRegistry;
use pocketmine\plugin\PluginBase;

final class Customies extends PluginBase
{
    private ItemRegistry $items;
    private BlockRegistry $blocks;
    private EntityRegistry $entities;
    private CreativeGroupRegistry $creativeGroups;
    private ContentRegistry $content;

    protected function onEnable(): void
    {
        $this->creativeGroups = new CreativeGroupRegistry();
        $this->content = new ContentRegistry($this->getServer()->getAsyncPool());
        $this->items = new ItemRegistry($this->creativeGroups, $this->content);
        $this->blocks = new BlockRegistry($this->creativeGroups, $this->content);
        $this->entities = new EntityRegistry($this->content);
        $this->getServer()->getPluginManager()->registerEvents(new ContentPacketListener($this->content), $this);
    }

    protected function onDisable(): void
    {
        $this->content->closeRegistration();
        $this->creativeGroups->close();
    }

    public function getItems(): ItemRegistry
    {
        return $this->items;
    }

    public function getBlocks(): BlockRegistry
    {
        return $this->blocks;
    }

    public function getEntities(): EntityRegistry
    {
        return $this->entities;
    }
}
