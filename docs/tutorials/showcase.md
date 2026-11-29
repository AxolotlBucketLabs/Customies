# Showcase walkthrough

The [Showcase consumer plugin](../../examples/plugins/Showcase/README.md) demonstrates several APIs together. It adds a food item, a tiered pickaxe, a custom block with two Boolean server states, a crafting recipe, and a registered entity class. It is a teaching example, not a complete game feature.

Install the plugin and the [matching resource pack](../../examples/packs/CustomiesExamples_RP/README.md), then restart the server. Use `/customies_showcase items` to receive the items and block item. Use `/customies_showcase guide` to spawn the entity at your location.

## Follow the content definition

`ShowcaseContent::register()` receives the shared item, block, and entity registries plus Axolotl-MP's `CraftingManager`. It does not access a Customies singleton or private state. The plugin's `plugin.yml` makes Customies a startup dependency.

The field pickaxe extends the server's `Pickaxe` class, so block harvesting and durability use the normal server item implementation. The resource pack only supplies its icon. The tart extends `Food` and specifies its server hunger and saturation values. Client-side food animation and use presentation are not proven by these server classes.

The ore's `charged` property is part of the server block state. Its serializer and deserializer map this state to `BlockStateData`, while `clientStateOrder` explicitly declares which state receives metadata zero and one. The palette lists the same property enum. The static pack gives the block a full-cube texture. The example does not claim that the Bedrock client exposes a visual difference between charged states because no state-specific material permutations are included.

The guide entity registers an actor identifier and a save name with Axolotl-MP. The resource pack includes a `client_entity` definition, geometry, texture, and render controller. The PHP registration alone does not provide those visual assets or AI behavior.

## Exercise the recipe and persistence paths

The example registers a one-slot amethyst shard recipe through the server's `CraftingManager`. Integration builds and round-trips `CraftingDataPacket` with the custom output item ID. The client's recipe book appearance and craft interaction still require an in-game check.

The showcase items use the default item serializer. If a future item stores extra runtime fields, add paired `SavedItemData` callbacks and test a disk round trip. The [persistence guide](../guides/persistence.md) explains the boundary.
