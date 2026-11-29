# Scenario tests

Place focused runtime scenarios under `items/`, `blocks/`, `entities/`, `permutations/`, `persistence/`, or `resource-packs/`. Keep each scenario independent when it changes Axolotl-MP's global registries. The cross-consumer registration suite in [`../integration/run.php`](../integration/run.php) remains the shared end-to-end coverage for those APIs.

The resource-pack scenario runner loads built `.mcpack` files through Axolotl-MP. It checks pack metadata and transfer hashes. Client rendering still requires a Bedrock client.
