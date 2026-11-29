# Showcase consumer plugin

Showcase registers four items, one two-state custom block, one shaped recipe, and one entity. Its code uses only public Customies registries and Axolotl-MP APIs. The complete client assets are in the [example resource pack](../../packs/CustomiesExamples_RP/README.md).

## Install

1. Build Customies from the repository root.
2. Build this plugin with DevTools:

   ```powershell
   $projectRoot = (Get-Location).Path
   $devTools = "C:/path/to/DevTools"
   php -d phar.readonly=0 "$devTools/bin/devtools.php" build --project="$projectRoot/examples/plugins/Showcase" --out="$projectRoot/build/examples/Showcase" --overwrite --json
   ```

3. Install `Customies.phar` and `CustomiesShowcase.phar` in the server `plugins/` directory.
4. Install the matching resource pack and restart the server.
5. In game, run `/customies_showcase items` or `/customies_showcase guide`.

Both plugin PHARs must be built against the same Axolotl-MP API as Customies. The project CI uses the official pinned DevTools build action for each consumer project.

## What to expect

The items are added to the player's inventory. The tart uses Axolotl-MP's `Food` class and the pickaxe uses its `Pickaxe` class. The amethyst shard recipe is registered through the server's `CraftingManager`. The block's server state has `showcase:charged` values `0` and `1`. The guide is an inert server entity with a resource-pack client model.

Server registration, the block's state enumeration, recipe output, entity actor identifier, and packet registration are covered by local integration checks. The custom item icons, client recipe book, block placement, state visuals, and entity model still need in-game verification. The two block states currently use the same static texture.

See [blocks](../../../docs/guides/blocks.md), [entities](../../../docs/guides/entities.md), [creative groups and crafting](../../../docs/guides/creative-and-crafting.md), and the [Showcase walkthrough](../../../docs/tutorials/showcase.md).
