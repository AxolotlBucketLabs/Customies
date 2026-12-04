<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Integration;

use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use AxolotlBucketLabs\Customies\Registry\EntityRegistry;
use AxolotlBucketLabs\Customies\Registry\ItemRegistry;

interface ConsumerIntegrationFixture
{
    /**
     * @return list<string> Custom entity identifiers that must appear in the actor identifier packet.
     */
    public function register(ItemRegistry $items, BlockRegistry $blocks, EntityRegistry $entities): array;
}
