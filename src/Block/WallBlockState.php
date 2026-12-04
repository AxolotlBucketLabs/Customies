<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use pocketmine\block\utils\WallConnectionType;

final readonly class WallBlockState
{
    public function __construct(
        public bool $post,
        public ?WallConnectionType $north,
        public ?WallConnectionType $south,
        public ?WallConnectionType $west,
        public ?WallConnectionType $east,
    ) {}

    /**
     * Returns all 162 combinations in post, north, south, west, east order.
     * Each connection uses none, short, tall order, with east changing fastest.
     *
     * @return list<self>
     */
    public static function all(): array
    {
        $connections = [null, WallConnectionType::SHORT, WallConnectionType::TALL];
        $states = [];
        foreach ([false, true] as $post) {
            foreach ($connections as $north) {
                foreach ($connections as $south) {
                    foreach ($connections as $west) {
                        foreach ($connections as $east) {
                            $states[] = new self($post, $north, $south, $west, $east);
                        }
                    }
                }
            }
        }

        return $states;
    }
}
