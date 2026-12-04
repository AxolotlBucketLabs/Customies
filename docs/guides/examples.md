# Build examples

Example plugins and resource packs are separate artifacts. Plugins run on Axolotl-MP. Packs provide client assets.

## Build Customies

Check out DevTools at the commit pinned in the [build workflow](../../.github/workflows/build.yml). Install its locked dependencies with the command in that workflow. Run the following from the Customies repository root using Axolotl-MP's PHP 8.4 binary:

```powershell
$projectRoot = (Get-Location).Path
$devTools = "C:/path/to/DevTools"
php -d phar.readonly=0 "$devTools/bin/devtools.php" build --project="$projectRoot" --out="$projectRoot/build" --overwrite --json
```

The result is `build/Customies.phar`.

## Build an example plugin

With the same DevTools checkout and PHP binary, build an example from the repository root:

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

The command writes one `.mcpack` per pack under `build/examples/`. Follow the [resource-pack installation guide](resource-packs.md#install-on-axolotl-mp) to enable a pack on the server.

## Validate

Run the example checks from the repository root:

```powershell
composer run lint:examples
composer run build:examples
composer run test:resource-pack
```

The checks validate source structure, pack manifests, identifiers, asset references, and archives. See the [example index](../../examples/README.md) for each plugin and pack, and its [attribution notice](../../examples/ASSET_ATTRIBUTION.md) for asset licenses.
