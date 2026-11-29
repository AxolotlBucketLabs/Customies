# CustomTools_RP resource pack

This standalone pack supplies the client resources for `customtools:iron_wrench` in the [Custom tools plugin](../../plugins/CustomTools/README.md).

Implements an Iron Wrench using Axolotl-MP's native pickaxe behavior.

## Install

1. From the repository root, run `composer run build:examples`.
2. Install `build/examples/CustomTools.mcpack` using the server's configured resource pack directory.
3. Import or enable the same pack in the Bedrock client for local testing.
4. Install the matching [CustomTools plugin](../../plugins/CustomTools/README.md) and restart the server.

The plugin registers server identifiers and behavior. This pack supplies client textures and definitions. The two sides must use matching identifiers.

## Source and verification

Assets and suitable definitions were adapted from Microsoft's [minecraft-samples](https://github.com/microsoft/minecraft-samples) at commit [5e04b6f719c316b0611f569af0cab7d6e9a2fb26](https://github.com/microsoft/minecraft-samples/tree/5e04b6f719c316b0611f569af0cab7d6e9a2fb26). The source is MIT licensed. Its license text is included in `LICENSES/MIT.txt`. This example is not endorsed by Microsoft.

See [asset attribution](ASSET_ATTRIBUTION.md) for source paths and modifications.

Local checks validate manifests, JSON references, atlas files, and packaging. Axolotl-MP's pack loader checks the archive. No real Bedrock client has been used in this checkout, so in-game visuals are unverified.
