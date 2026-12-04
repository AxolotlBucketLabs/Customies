<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

final readonly class LanternBlockState
{
    public function __construct(public bool $hanging) {}

    /**
     * Returns the floor and ceiling placement states in that order.
     *
     * @return list<self>
     */
    public static function all(): array
    {
        return [new self(false), new self(true)];
    }
}
