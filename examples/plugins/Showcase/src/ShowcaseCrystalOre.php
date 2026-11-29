<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\Showcase;

use Generator;
use pocketmine\block\Block;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\data\runtime\RuntimeDataDescriber;

final class ShowcaseCrystalOre extends Block{
	public function __construct(BlockIdentifier $identifier, private bool $charged = false){
		parent::__construct($identifier, "Crystal Ore", new BlockTypeInfo(new BlockBreakInfo(3.0)));
	}

	protected function describeBlockOnlyState(RuntimeDataDescriber $writer) : void{
		$writer->bool($this->charged);
	}

	public function generateStatePermutations() : Generator{
		yield clone $this;
		$charged = clone $this;
		$charged->charged = true;
		yield $charged;
	}

	public function isCharged() : bool{
		return $this->charged;
	}
}
