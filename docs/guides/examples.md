# Build examples

Example plugins and resource packs are separate artifacts. Plugins run on Axolotl-MP. Packs provide client assets.

## Build a plugin

Check out DevTools at the commit pinned in the [build workflow](../../.github/workflows/build.yml). Install its locked dependencies with the command in that workflow, then build a plugin from the repository root:

```powershell
$projectRoot = (Get-Location).Path
$devTools = "C:/path/to/DevTools"
php -d phar.readonly=0 "$devTools/bin/devtools.php" build --project="$projectRoot/examples/plugins/CustomItems" --out="$projectRoot/build/examples/CustomItems" --overwrite --json
```

Replace `CustomItems` with the example directory. Install the resulting PHAR with Customies in Axolotl-MP's `plugins/` directory. Consumers load during `STARTUP` and declare `Customies` in `depend`.

## Build resource packs

Build every pack listed in [`examples/catalog.json`](../../examples/catalog.json):

```powershell
composer run build:examples
```

The command writes one `.mcpack` per example under `build/examples/`. Add the pack file to the server's configured resource pack directory and to `resource_stack` in `resource_packs.yml`. To test locally, also import the pack in the client.

## Validate

Run the example checks from the repository root:

```powershell
composer run lint:examples
composer run build:examples
composer run test:resource-pack
```

The checks validate source structure, pack manifests, identifiers, asset references, and archives. They do not verify client rendering. See the [example index](../../examples/README.md) for each plugin and pack, and its [attribution notice](../../examples/ASSET_ATTRIBUTION.md) for asset licenses.
