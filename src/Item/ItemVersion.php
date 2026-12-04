<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Item;

/** Bedrock protocol version field for an ItemTypeEntry. */
enum ItemVersion: int
{
    case LEGACY = 0;
    case DATA_DRIVEN = 1;
    case NONE = 2;
}
