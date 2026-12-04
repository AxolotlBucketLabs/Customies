<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Integration;

use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\network\mcpe\protocol\types\ItemTypeEntry;

final class ItemTypeDictionaryAdapter
{
    private const MAXIMUM_SIGNED_INT16 = 0x7fff;
    private const INTEGER_TO_STRING_ID_MAP = "intToStringIdMap";
    private const STRING_TO_INTEGER_ID_MAP = "stringToIntMap";
    private const ITEM_TYPES = "itemTypes";

    public function assertAvailable(ItemTypeEntry $entry): void
    {
        $dictionary = TypeConverter::getInstance()->getItemTypeDictionary();
        $numericId = $entry->getNumericId();
        $identifier = $entry->getStringId();
        if ($numericId <= 0 || $numericId > self::MAXIMUM_SIGNED_INT16) {
            throw new \InvalidArgumentException("Custom item runtime ID must fit the positive signed 16-bit ItemRegistryPacket field");
        }

        $intToString = AxolotlInternalProperties::readArray($dictionary, self::INTEGER_TO_STRING_ID_MAP);
        $stringToInt = AxolotlInternalProperties::readArray($dictionary, self::STRING_TO_INTEGER_ID_MAP);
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
        $intToString = AxolotlInternalProperties::readArray($dictionary, self::INTEGER_TO_STRING_ID_MAP);
        $stringToInt = AxolotlInternalProperties::readArray($dictionary, self::STRING_TO_INTEGER_ID_MAP);
        $entries = $dictionary->getEntries();

        $intToString[$numericId] = $identifier;
        $stringToInt[$identifier] = $numericId;
        $entries[] = $entry;
        AxolotlInternalProperties::writeArray($dictionary, self::INTEGER_TO_STRING_ID_MAP, $intToString);
        AxolotlInternalProperties::writeArray($dictionary, self::STRING_TO_INTEGER_ID_MAP, $stringToInt);
        AxolotlInternalProperties::writeArray($dictionary, self::ITEM_TYPES, $entries);
    }
}
