<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Registry;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use pocketmine\inventory\CreativeCategory;
use pocketmine\inventory\CreativeGroup;
use pocketmine\inventory\CreativeInventory;
use pocketmine\item\Item;
use pocketmine\lang\Translatable;

final class CreativeGroupRegistry
{
    /** @var array<string, CreativeGroup> */
    private array $groups = [];
    /** @var array<string, true> */
    private array $ambiguousGroups = [];
    private bool $indexed = false;
    private bool $contentChangedCallbackRegistered = false;
    private int $suppressedContentChanges = 0;
    /** @var \Closure() : void */
    private \Closure $contentChangedCallback;

    public function __construct()
    {
        $this->contentChangedCallback = function (): void {
            if ($this->suppressedContentChanges > 0) {
                --$this->suppressedContentChanges;
                return;
            }
            $this->indexed = false;
        };
    }

    public function resolve(CreativeInventoryInfo $info, Item $defaultIcon): ?CreativeGroup
    {
        $groupName = $info->groupName;
        if ($groupName === null) {
            return null;
        }

        $this->indexExistingGroups();
        $key = self::makeKey($info->category, $groupName);
        if (isset($this->ambiguousGroups[$key])) {
            throw new \InvalidArgumentException("Creative group $groupName is ambiguous in category {$info->category->name}");
        }
        $group = $this->groups[$key] ?? null;
        if ($group !== null) {
            self::validateIcon($info, $group);
            return $group;
        }

        return new CreativeGroup($groupName, clone ($info->groupIcon ?? $defaultIcon));
    }

    public function add(CreativeInventoryInfo $info, Item $item, ?CreativeGroup $group): void
    {
        if ($info->groupName === null) {
            if ($group !== null) {
                throw new \LogicException("Cannot register a creative group without a group name");
            }
        } elseif ($group === null) {
            throw new \LogicException("A named creative group must resolve to a CreativeGroup");
        } else {
            $key = self::makeKey($info->category, $info->groupName);
            if (isset($this->ambiguousGroups[$key])) {
                throw new \LogicException("Cannot add an item to an ambiguous creative group");
            }
            $existing = $this->groups[$key] ?? null;
            if ($existing !== null && $existing !== $group) {
                throw new \LogicException("Creative group registration changed identity after it was resolved");
            }
            $this->groups[$key] = $group;
        }

        $this->suppressedContentChanges = 1;
        try {
            CreativeInventory::getInstance()->add($item, $info->category, $group);
        } finally {
            $this->suppressedContentChanges = 0;
        }
    }

    public function close(): void
    {
        if (!$this->contentChangedCallbackRegistered) {
            return;
        }
        CreativeInventory::getInstance()->getContentChangedCallbacks()->remove($this->contentChangedCallback);
        $this->contentChangedCallbackRegistered = false;
        $this->indexed = false;
        $this->groups = [];
        $this->ambiguousGroups = [];
    }

    private function indexExistingGroups(): void
    {
        if ($this->indexed) {
            return;
        }

        $this->groups = [];
        $this->ambiguousGroups = [];
        $inventory = CreativeInventory::getInstance();
        $inventory->getContentChangedCallbacks()->add($this->contentChangedCallback);
        $this->contentChangedCallbackRegistered = true;
        foreach ($inventory->getAllEntries() as $entry) {
            $group = $entry->getGroup();
            if ($group === null) {
                continue;
            }
            $name = self::getMatchingName($group);
            if ($name === null) {
                continue;
            }
            $key = self::makeKey($entry->getCategory(), $name);
            $existing = $this->groups[$key] ?? null;
            if ($existing !== null && $existing !== $group) {
                $this->ambiguousGroups[$key] = true;
            } else {
                $this->groups[$key] = $group;
            }
        }
        $this->indexed = true;
    }

    private static function getMatchingName(CreativeGroup $group): ?string
    {
        $groupName = $group->getName();
        if ($groupName instanceof Translatable) {
            return $groupName->getParameters() === [] ? $groupName->getText() : null;
        }
        return $groupName;
    }

    private static function validateIcon(CreativeInventoryInfo $info, CreativeGroup $group): void
    {
        if ($info->groupIcon !== null && !$info->groupIcon->equals($group->getIcon())) {
            throw new \InvalidArgumentException("Creative group {$info->groupName} already exists with a different icon");
        }
    }

    private static function makeKey(CreativeCategory $category, string $groupName): string
    {
        return $category->name . "\0" . $groupName;
    }
}
