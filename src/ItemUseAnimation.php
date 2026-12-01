<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

/** Known Bedrock item use animation identifiers. Client behavior varies by value. */
enum ItemUseAnimation : string{
	case NONE = "none";
	case EAT = "eat";
	case DRINK = "drink";
	case BOW = "bow";
	case BLOCK = "block";
	case CAMERA = "camera";
	case CROSSBOW = "crossbow";
	case BRUSH = "brush";
	case SPEAR = "spear";
	case SPYGLASS = "spyglass";
}
