<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Item;

final class RepairAmountQuery
{
    public const REMAINING_DURABILITY = "context.other->query.remaining_durability";
    public const QUARTER_MAX_DURABILITY = "query.max_durability * 0.25";

    private function __construct() {}
}
