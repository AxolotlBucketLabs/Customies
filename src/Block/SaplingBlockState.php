<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

final readonly class SaplingBlockState
{
    public function __construct(public bool $ready) {}

    /**
     * Returns the unready and ready states in that order.
     *
     * @return list<self>
     */
    public static function all(): array
    {
        return [new self(false), new self(true)];
    }
}
