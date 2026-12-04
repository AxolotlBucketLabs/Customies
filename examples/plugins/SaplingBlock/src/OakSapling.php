<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\SaplingBlock;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\Sapling;
use pocketmine\block\utils\SaplingType;

final class OakSapling extends Sapling
{
    public const IDENTIFIER = "saplingblock:oak_sapling";
    public const READY_PROPERTY = "saplingblock:ready";

    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct(
            $identifier,
            "Oak Sapling",
            new BlockTypeInfo(new BlockBreakInfo(0.0)),
            SaplingType::OAK,
        );
    }
}
