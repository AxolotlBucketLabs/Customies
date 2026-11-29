# Example plugins and resource packs

Choose a capability from the [example index](../../examples/README.md), read its plugin README, and install the resource pack linked from that page. Every plugin has its own `plugin.yml` and independent source tree.

## Build one plugin

Build an example from the repository root with the pinned DevTools checkout:

```powershell
$projectRoot = (Get-Location).Path
$devTools = "C:/path/to/DevTools"
php -d phar.readonly=0 "$devTools/bin/devtools.php" build --project="$projectRoot/examples/plugins/CustomItems" --out="$projectRoot/build/examples/CustomItems" --overwrite --json
```

Replace the example directory with the one you selected. Install the produced PHAR with Customies. Every consumer loads during `STARTUP` and declares Customies as a hard dependency.

## Build all resource packs

`composer run build:examples` creates a reproducible `.mcpack` for each pack in the catalog. The linter validates manifests, atlas references, UUIDs, identifiers, JSON references, and localization. The Axolotl-MP loader check parses the archive manifest and verifies its transfer hash.

Every pack includes the Microsoft MIT license notice and a source record. A resource pack defines client visuals. It does not install server Behavior Pack functionality.

## Verification scope

Static validation and server loader checks do not prove that a Bedrock client renders textures, attachables, animations, creative groups, or recipe UI correctly. These packs have not been tested in a real Bedrock client.
