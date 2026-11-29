# Resource packs

Customies registers server identifiers and packet data. It does not create, upload, or force-enable a client resource pack. Clients need compatible visual assets for custom icons, block textures, and entity models.

## Pack layout

Every example has its own resource pack when client assets are needed. The [example index](../../examples/README.md) links each plugin to its matching pack. The packs use official Microsoft sample textures, geometry, attachables, animations, and client entity definitions where they fit the example. The source revision, license, copied files, and adaptations are recorded in each pack's attribution file.

Pack texture keys are aliases. The item's `minecraft:icon` component references an item atlas alias. The block palette's material instance references a terrain atlas alias. Custom entity identifiers in the client entity definition must match the server actor identifier.

```mermaid
flowchart TB
    Plugin["Consumer PHP plugin"] -->|register identifiers and server behavior| Server["Customies and Axolotl-MP"]
    Server -->|registry and world packets| Client["Bedrock client"]
    Pack["Matching resource pack"] -->|textures, models, and localization| Client
    Plugin -.->|identifiers must match| Pack
```

## Install on Axolotl-MP

1. Run `composer run build:examples` to create one `.mcpack` for each standalone example.
2. Copy the `.mcpack` into Axolotl-MP's configured resource pack directory.
3. Add its filename to the `resource_stack` list in `resource_packs.yml`. Axolotl-MP reads its UUID and content hash from the archive.
4. Set `force_resources` according to the server policy for required client resources.
5. Restart the server and join with a supported client to verify pack acceptance and visuals.

For a manually installed client pack, import the `.mcpack` into the target Bedrock client and enable it for the world or global resources. That checks pack parsing, but it does not verify Customies packet integration.

## Resource pack versus behavior pack

A resource pack describes client presentation. A behavior pack can describe Add-On item, block, or entity behavior. Axolotl-MP Customies does not implement those behavior pack JSON systems. Server behavior comes from the registered PHP item, block, and entity classes, while the client resource pack provides presentation. A successful manifest or atlas validation does not prove the client will accept every network component.

## Assets and reproducibility

The example packs reuse Microsoft sample assets under the included MIT license. Their image dimensions and JSON references are checked locally. These checks do not prove client-side rendering. The packs have not been tested in a real Bedrock client.
