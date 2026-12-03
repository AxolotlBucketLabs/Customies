<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\SerializationAndPersistence;

use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;

final class MarkedPear extends Item
{
    public function __construct(ItemIdentifier $identifier, private int $quality)
    {
        parent::__construct($identifier, "Marked Pear");
    }

    public function getQuality(): int
    {
        return $this->quality;
    }

    public function setQuality(int $quality): void
    {
        if ($quality < 0 || $quality > 5) {
            throw new \InvalidArgumentException("Pear quality must be between 0 and 5");
        }
        $this->quality = $quality;
    }
}
