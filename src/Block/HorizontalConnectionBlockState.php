<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

final readonly class HorizontalConnectionBlockState
{
    public function __construct(
        public bool $north,
        public bool $east,
        public bool $south,
        public bool $west,
    ) {}

    /**
     * Returns all 16 connection combinations in north, east, south, west property order.
     * Each property's false state comes before its true state.
     *
     * @return list<self>
     */
    public static function all(): array
    {
        $states = [];
        foreach ([false, true] as $north) {
            foreach ([false, true] as $east) {
                foreach ([false, true] as $south) {
                    foreach ([false, true] as $west) {
                        $states[] = new self($north, $east, $south, $west);
                    }
                }
            }
        }

        return $states;
    }
}
