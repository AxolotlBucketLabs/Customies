<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Integration;

use Generator;
use pocketmine\block\Block;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\data\runtime\RuntimeDataDescriber;

final class WorkerPermutationIntegrationBlock extends Block
{
    public function __construct(BlockIdentifier $identifier, private bool $powered = false)
    {
        parent::__construct($identifier, "Worker Permutation Integration Block", new BlockTypeInfo(new BlockBreakInfo(1.0)));
    }

    protected function describeBlockOnlyState(RuntimeDataDescriber $writer): void
    {
        $writer->bool($this->powered);
    }

    public function setPowered(bool $powered): void
    {
        $this->powered = $powered;
    }

    public function isPowered(): bool
    {
        return $this->powered;
    }

    public function generateStatePermutations(): Generator
    {
        yield clone $this;
        $powered = clone $this;
        $powered->powered = true;
        yield $powered;
    }
}
