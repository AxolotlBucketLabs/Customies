<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

/**
 * Support component shapes confirmed by the BedrockData stable 1.26.66.1 capture.
 *
 * @see https://github.com/AxolotlBucketLabs/BedrockData/blob/d718f59519ba9fc8e2264f4efebe91c696f52f8d/data/versions/stable/1.26.66.1/customies/blocks.json
 */
enum BlockSupportShape: string
{
    case STAIR = "stair";
}
