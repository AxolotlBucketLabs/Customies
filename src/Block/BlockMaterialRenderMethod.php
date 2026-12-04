<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

/**
 * Known Bedrock material render method values. The list is not exhaustive.
 *
 * @see https://github.com/AxolotlBucketLabs/BedrockData/blob/latest-stable/data/versions/stable/1.26.66.1/customies/blocks.json
 */
final class BlockMaterialRenderMethod
{
    public const OPAQUE = "opaque";
    public const ALPHA_TEST_SINGLE_SIDED = "alpha_test_single_sided";

    private function __construct() {}
}
