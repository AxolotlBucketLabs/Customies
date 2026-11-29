# Troubleshooting

## Registration says the content window is closed

Set both Customies and the consumer plugin to `load: STARTUP`. Add `Customies` to the consumer plugin's hard `depend` list. Register in `onEnable()` synchronously. Do not defer registration to a scheduled task or worker.

## A registered item does not resolve by name

Check that the item identifier exactly matches the string used in `register()`. Identifiers are lowercase and namespaced. Use the shared plugin registry from the `Customies` instance. A separate registry object does not contain other plugins' definitions.

## An icon, block texture, or entity is missing

Check that the resource pack is installed and enabled, that the atlas key exactly matches the network payload, and that the atlas path points to an existing PNG without a file extension. Check client logs for invalid resource definitions. A server registry entry does not upload a missing texture.

## A block state is rejected

Compare the generated server permutations, serializer values, palette `properties` enum, and `clientStateOrder`. Every property combination must exist exactly once. The initial factory state must be one of the generated permutations. Registering a new state order into a world with saved blocks can cause incompatible persistent state. Use a fresh world to avoid conflicts with existing saved blocks.

## An entity has no custom appearance

Verify the exact identifier in the server class, `EntityRegistry`, and resource pack `client_entity` file. Confirm that the client entity references an existing geometry, texture, and render controller. The PHP entity class does not generate a client model or Add-On AI behavior.

## The recipe is missing

Register through `$this->getServer()->getCraftingManager()` during startup. Use recipe inputs supported by Bedrock's recipe model. It cannot express exact matching on arbitrary custom item NBT.

## The `.mcpack` fails to import

Run `composer run lint:examples`, then `composer run build:examples`. Confirm the generated archive has `manifest.json` at its root, that all UUID values are valid and unique, and that each referenced texture path exists. Reimport after changing a pack version because Bedrock can cache imported resources.
