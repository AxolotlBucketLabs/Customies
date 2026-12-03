<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\BlockPermutations;

use Generator;
use pocketmine\block\Block;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\data\runtime\RuntimeDataDescriber;

final class NumberedDie extends Block
{
    public function __construct(BlockIdentifier $identifier, private bool $charged = false)
    {
        parent::__construct($identifier, "Numbered Die", new BlockTypeInfo(new BlockBreakInfo(1.5)));
    }

    protected function describeBlockOnlyState(RuntimeDataDescriber $writer): void
    {
        $writer->bool($this->charged);
    }

    public function generateStatePermutations(): Generator
    {
        yield clone $this;
        $charged = clone $this;
        $charged->charged = true;
        yield $charged;
    }

    public function isCharged(): bool
    {
        return $this->charged;
    }

    public function setCharged(bool $charged): void
    {
        $this->charged = $charged;
    }
}
