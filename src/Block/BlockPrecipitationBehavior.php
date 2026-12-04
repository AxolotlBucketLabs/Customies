<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

/**
 * Precipitation values observed in the protocol 2225 block definition capture.
 * This enum is not an exhaustive list of values accepted by Bedrock.
 *
 * @see https://github.com/Falcon-MC/BedrockData/blob/e3b35bcf5853a1f6def4d4f2aa661e20c8af1849/data/2225/block_definitions.nbt
 */
enum BlockPrecipitationBehavior: string
{
    case NONE = "none";
    case SNOWLOGGING = "snowlogging";
}
