# QuickStart consumer plugin

QuickStart registers one data-driven item with the identifier `quickstart:star_shard`. Its item registry data references the `quickstart:star_shard` icon alias in the [example resource pack](../../packs/CustomiesExamples_RP/README.md).

## Install

1. Build `Customies.phar` from the repository root or use a compatible local build.
2. Build this consumer with DevTools from the repository root:

   ```powershell
   $projectRoot = (Get-Location).Path
   $devTools = "C:/path/to/DevTools"
   php -d phar.readonly=0 "$devTools/bin/devtools.php" build --project="$projectRoot/examples/plugins/QuickStart" --out="$projectRoot/build/examples/QuickStart" --overwrite --json
   ```

3. Copy `Customies.phar` and `CustomiesQuickStart.phar` into the server `plugins/` directory.
4. Install the example resource pack as described in its README.
5. Restart the server. QuickStart registers its item at startup. It has no command because other plugins can retrieve it with `$customies->getItems()->get("quickstart:star_shard")`.

## Demonstrated behavior

The plugin declares `load: STARTUP` and `depend: [Customies]`, retrieves the shared plugin instance, and registers from its `onEnable()`. It uses the server-assigned type ID and returns a fresh item through the shared registry.

The registration, item registry entry, and cross-consumer lookup path have source integration coverage. The new example icon has not been checked in a real Bedrock client. This minimal class only demonstrates item identity and registry integration. Add a server item subclass when the item should have food, tool, cooldown, or other server behavior.

See [custom items](../../../docs/guides/items.md), the [quick-start tutorial](../../../docs/tutorials/quick-start.md), and the [capability status](../../../docs/reference/capabilities.md).
