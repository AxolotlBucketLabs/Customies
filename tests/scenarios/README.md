# Scenario tests

Place focused runtime scenarios under `items/`, `blocks/`, `entities/`, `permutations/`, `persistence/`, or `resource-packs/`. Keep each scenario independent when it changes Axolotl-MP's global registries. The cross-consumer registration suite in [`../integration/run.php`](../integration/run.php) covers API interoperability. The `consumers/` Golem scenario loads the migrated consumer PHARs together and checks registry and login packet coexistence.

The resource-pack scenario runner loads built `.mcpack` files through Axolotl-MP. It checks pack metadata and transfer hashes. Client rendering still requires a Bedrock client.
