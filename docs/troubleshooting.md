# Troubleshooting

## Registration says the content window is closed

Set both Customies and the consumer plugin to `load: STARTUP`. Add `Customies` to the consumer plugin's hard `depend` list. Register in `onEnable()` synchronously. Do not defer registration to a scheduled task or worker.

## A registered item does not resolve by name

Check that the item identifier exactly matches the string used in `register()`. Identifiers are lowercase and namespaced. Use the shared plugin registry from the `Customies` instance. A separate registry object does not contain other plugins' definitions.

## An icon, block texture, or entity is missing

Check that the resource pack is installed and enabled, that the atlas key exactly matches the network payload, and that the atlas path points to an existing PNG without a file extension. Check client logs for invalid resource definitions. A server registry entry does not upload a missing texture. The example icon and block visuals have not been verified in a real Bedrock client.

## A block state is rejected

Compare the generated server permutations, serializer values, palette `properties` enum, and `clientStateOrder`. Every property combination must exist exactly once. The initial factory state must be one of the generated permutations. Registering new state order into a world with old saved blocks can cause incompatible persistent state. Use a fresh test world first.

## An entity has no custom appearance

Verify the exact identifier in the server class, `EntityRegistry`, and resource pack `client_entity` file. Confirm that the client entity references an existing geometry, texture, and render controller. The PHP entity class does not generate a client model or Add-On AI behavior.

## The recipe is missing

Register through `$this->getServer()->getCraftingManager()` during startup. Verify server recipe packet output and client recipe book behavior independently. Do not use exact NBT matching for client recipe inputs because Bedrock's recipe input model does not express that requirement.

## Checks cannot find Axolotl-MP APIs

Set `AXOLOTL_POCKETMINE_ROOT` to an Axolotl-MP source tree containing the native dynamic content API and install its production Composer dependencies. Hosted CI requires a public full commit SHA in the `AXOLOTL_PM_ANALYSIS_REF` repository variable. A commit available only in a developer clone cannot be fetched by GitHub Actions.

## The `.mcpack` fails to import

Run `composer run lint:examples`, then `composer run build:examples`. Confirm the generated archive has `manifest.json` at its root, that all UUID values are valid and unique, and that each referenced texture path exists. Reimport after changing a pack version because Bedrock can cache imported resources.
