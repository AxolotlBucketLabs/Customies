<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\GlassPaneBlock;

use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\GlassPane;

final class OakGlassPane extends GlassPane
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Oak Glass Pane", new BlockTypeInfo(new BlockBreakInfo(0.3)));
    }
}
