# Quick start

This tutorial registers a single data-driven item and resolves it from the server's shared Customies registry.

## Requirements

- An Axolotl-MP build containing `DynamicContentRegistry`.
- PHP 8.4 or PHP 8.5.
- Customies installed as a plugin.
- A resource pack containing the matching icon key and texture.

The current native content API exists on an unpublished Axolotl-MP branch. A release of Customies cannot run on a server build that lacks that API. See [cross-repository dependencies](../reference/capabilities.md#version-support).

## Install and declare the dependency

Put `Customies.phar` in the server `plugins/` directory. The consumer plugin should include the following metadata. Its `main` value must point to the plugin's actual entry class.

```yaml
name: StarShard
main: Example\StarShard\StarShardPlugin
src-namespace-prefix: Example\StarShard
version: 1.0.0
api: [5.0.0]
load: STARTUP
depend:
  - Customies
```

## Register the item

The complete plugin is in [QuickStart](../../examples/plugins/QuickStart/README.md). The small registration method below uses the same identifier for the item, Bedrock registry data, and resource pack key.

```php
public static function register(ItemRegistry $items) : void{
	$items->register(
		"quickstart:star_shard",
		static fn(int $typeId) : Item => new Item(new ItemIdentifier($typeId), "Star Shard"),
		static fn(int $typeId, Item $item) : CompoundTag => CompoundTag::create()
			->setTag("components", CompoundTag::create()
				->setTag("minecraft:icon", CompoundTag::create()->setString("texture", "quickstart:star_shard")))
			->setInt("id", $typeId)
			->setString("name", "quickstart:star_shard")
	);
}
```

In the consumer plugin's `onEnable()`, get the shared `Customies` plugin instance from the plugin manager and call `QuickStartContent::register($customies->getItems())`. Throw a clear startup exception if the dependency is unavailable. Do not construct a second registry.

## Install the matching resource pack

Package [CustomiesExamples_RP](../../examples/packs/CustomiesExamples_RP/README.md) as a `.mcpack`, then place it in Axolotl-MP's configured server resource pack directory and list it in `resource_packs.yml`. For standalone clients, import and enable the same resource pack. The pack supplies a client icon and translation. It does not define item behavior.

## Verify

Restart the server after registration changes. Join with the pack enabled and search for `quickstart:star_shard` in creative inventory. Server-side registration and packet contents are covered by local integration tests. The exact icon rendering for this new example has not been verified with a real Bedrock client, so treat that visual result as unverified until you test it on your target client version.
