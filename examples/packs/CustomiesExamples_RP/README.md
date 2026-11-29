# CustomiesExamples resource pack

This resource pack contains original pixel textures, localization, item and terrain atlas entries, and a client entity definition with geometry and a render controller. It is used by the [QuickStart](../../plugins/QuickStart/README.md) and [Showcase](../../plugins/Showcase/README.md) plugins.

## Build and validate

From the repository root, install the Composer development dependencies and run:

```powershell
composer run lint:examples
composer run build:examples
$env:AXOLOTL_POCKETMINE_ROOT = "C:/path/to/Axolotl-MP"
composer run test:resource-pack
```

The generated archive is `build/examples/CustomiesExamples.mcpack`. The pack source is the directory containing this README. The build script puts `manifest.json` at the archive root and verifies that all source files were included.

## Install on a server

Copy `CustomiesExamples.mcpack` into Axolotl-MP's `resource_packs/` data directory. Add the filename to the `resource_stack` list in that directory's `resource_packs.yml`:

```yaml
force_resources: true
resource_stack:
  - CustomiesExamples.mcpack
```

Set `force_resources` according to your server policy. A required pack can prevent players without compatible resource support from joining. Axolotl-MP computes pack metadata from the archive. Restart the server after installing or updating the pack.

For standalone client testing, import the same `.mcpack` into the Bedrock client and enable it for the test world. Install the PHP plugins on the Axolotl-MP server as well. Pack import by itself tests only pack parsing, not Customies network registration.

## Files and identifiers

The item texture keys are `quickstart:star_shard`, `showcase:crystal_fragment`, `showcase:berry_tart`, and `showcase:field_pickaxe`. The block texture key is `showcase:crystal_ore`. The entity identifier and geometry are `showcase:guide` and `geometry.showcase_guide`.

The PHP texture generator writes the included PNG files deterministically. Run `php tools/generate-example-textures.php` to regenerate them. Do not replace these first-party assets with Marketplace assets without confirming redistribution rights.

The manifest and JSON structure are statically checked. The pack's actual appearance with the custom packet payloads has not been verified with a Bedrock client in this task. The current server API target is Minecraft 1.26.60, protocol 2225. A prior protocol smoke test used a 1.26.65 client on protocol 2225, but it did not include this pack.
