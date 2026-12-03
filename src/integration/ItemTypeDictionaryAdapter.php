<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\integration;

use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\network\mcpe\protocol\types\ItemTypeEntry;

final class ItemTypeDictionaryAdapter
{
    public function assertAvailable(ItemTypeEntry $entry): void
    {
        $dictionary = TypeConverter::getInstance()->getItemTypeDictionary();
        $numericId = $entry->getNumericId();
        $identifier = $entry->getStringId();
        if ($numericId <= 0 || $numericId > 0x7fff) {
            throw new \InvalidArgumentException("Custom item runtime ID must fit the positive signed 16-bit ItemRegistryPacket field");
        }

        $intToString = AxolotlInternalProperties::readArray($dictionary, "intToStringIdMap");
        $stringToInt = AxolotlInternalProperties::readArray($dictionary, "stringToIntMap");
        $entries = $dictionary->getEntries();
        if (isset($intToString[$numericId]) || isset($stringToInt[$identifier])) {
            throw new \InvalidArgumentException("Custom item type $identifier conflicts with an existing item type");
        }
        foreach ($entries as $existing) {
            if ($existing->getNumericId() === $numericId || $existing->getStringId() === $identifier) {
                throw new \InvalidArgumentException("Custom item type $identifier conflicts with an existing item type");
            }
        }
    }

    public function register(ItemTypeEntry $entry): void
    {
        $this->assertAvailable($entry);
        $dictionary = TypeConverter::getInstance()->getItemTypeDictionary();
        $numericId = $entry->getNumericId();
        $identifier = $entry->getStringId();
        $intToString = AxolotlInternalProperties::readArray($dictionary, "intToStringIdMap");
        $stringToInt = AxolotlInternalProperties::readArray($dictionary, "stringToIntMap");
        $entries = $dictionary->getEntries();

        $intToString[$numericId] = $identifier;
        $stringToInt[$identifier] = $numericId;
        $entries[] = $entry;
        AxolotlInternalProperties::write($dictionary, "intToStringIdMap", $intToString, "array");
        AxolotlInternalProperties::write($dictionary, "stringToIntMap", $stringToInt, "array");
        AxolotlInternalProperties::write($dictionary, "itemTypes", $entries, "array");
    }
}
