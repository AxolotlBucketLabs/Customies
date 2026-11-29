# Resource packs

Customies registers server identifiers and packet data. It does not create, upload, or force-enable a client resource pack. Clients need compatible visual assets for custom icons, block textures, and entity models.

## Pack layout

The [example resource pack](../../examples/packs/CustomiesExamples_RP/README.md) is a complete resource pack with a manifest, item and terrain texture atlases, localization, a client entity, geometry, a render controller, and original generated PNG textures. The atlas keys match the identifiers referenced by the PHP registrations.

Pack texture keys are aliases. The item's `minecraft:icon` component references an item atlas alias. The block palette's material instance references a terrain atlas alias. Custom entity identifiers in the client entity definition must match the server actor identifier.

## Install on Axolotl-MP

1. Run `composer run build:examples` to create `build/CustomiesExamples.mcpack`.
2. Copy the `.mcpack` into Axolotl-MP's configured resource pack directory.
3. Add its filename to the `resource_stack` list in `resource_packs.yml`. Axolotl-MP reads its UUID and content hash from the archive.
4. Set `force_resources` according to the server policy for required client resources.
5. Restart the server and join with a supported client to verify pack acceptance and visuals.

For a manually installed client pack, import the `.mcpack` into the target Bedrock client and enable it for the world or global resources. That checks pack parsing, but it does not verify Customies packet integration.

## Resource pack versus behavior pack

A resource pack describes client presentation. A behavior pack can describe Add-On item, block, or entity behavior. Axolotl-MP Customies does not implement those behavior pack JSON systems. Server behavior comes from the registered PHP item, block, and entity classes, while the client resource pack provides presentation. A successful manifest or atlas validation does not prove the client will accept every network component.

## Assets and reproducibility

The six PNGs in the example pack are generated from the checked-in deterministic source script. Run `php tools/generate-example-textures.php` after changing its pixel definitions. CI runs it in check mode to catch stale files. Do not add Marketplace or other third-party assets without confirming their license permits redistribution.
