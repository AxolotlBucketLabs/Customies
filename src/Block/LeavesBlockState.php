<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

final readonly class LeavesBlockState
{
    public function __construct(public bool $persistent, public bool $update) {}

    /**
     * Returns every persistent and update combination in a stable order.
     *
     * @return list<self>
     */
    public static function all(): array
    {
        return [
            new self(false, false),
            new self(false, true),
            new self(true, false),
            new self(true, true),
        ];
    }
}
