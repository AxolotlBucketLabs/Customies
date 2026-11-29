<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\Showcase;

use pocketmine\entity\Entity;
use pocketmine\entity\EntitySizeInfo;

final class ShowcaseGuideEntity extends Entity{
	public static function getNetworkTypeId() : string{
		return ShowcaseContent::GUIDE;
	}

	protected function getInitialSizeInfo() : EntitySizeInfo{
		return new EntitySizeInfo(0.8, 0.8);
	}

	protected function getInitialDragMultiplier() : float{
		return 0.0;
	}

	protected function getInitialGravity() : float{
		return 0.0;
	}
}
