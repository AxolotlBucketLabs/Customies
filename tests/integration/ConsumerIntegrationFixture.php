<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Integration;

use AxolotlBucketLabs\Customies\registry\BlockRegistry;
use AxolotlBucketLabs\Customies\registry\EntityRegistry;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;

interface ConsumerIntegrationFixture
{
    /**
     * @return list<string> Custom entity identifiers that must appear in the actor identifier packet.
     */
    public function register(ItemRegistry $items, BlockRegistry $blocks, EntityRegistry $entities): array;
}
