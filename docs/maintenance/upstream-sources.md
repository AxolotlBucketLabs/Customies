# Upstream source registry

Use only sources relevant to the change. Verify claims against the pinned server source and the protocol layer that owns packet encoding.

## Runtime and build dependencies

| Source | Current pin | Use |
| --- | --- | --- |
| [Axolotl-MP](https://github.com/axolotl-pm/PocketMine-MP) | `6726c0e7ce7d7162fd19a7a5c18b461690fb56dd` | Runtime IDs, item and block behavior, persistence, plugin lifecycle, worker execution, and packet sending. Check server source before changing integration. |
| [Axolotl BedrockProtocol](https://github.com/axolotl-pm/BedrockProtocol) | `64.0.0+bedrock-1.26.60`, commit [`f9d8b40`](https://github.com/axolotl-pm/BedrockProtocol/commit/f9d8b40da3940cef8242b0da34ba41fe49ea7364) | Packet structures, NBT serialization, and Bedrock protocol encoding. Keep wire changes in this dependency. |
| [shivammathur/setup-php](https://github.com/shivammathur/setup-php) | `2.40.0`, commit [`eb7c497`](https://github.com/shivammathur/setup-php/commit/eb7c497e18156a6bbabfef1d3a82760b9eda3962) | PHP 8.4 CLI with `iconv` for Customies Composer dependencies and lint. Unit/protocol tests, PHPStan, server integration/plugin-loader checks, and DevTools packaging use Axolotl-PM PHP with its server extensions. |
| [AxolotlBucketLabs DevTools](https://github.com/AxolotlBucketLabs/DevTools) | `v4.1.3`, commit [`ced366a`](https://github.com/AxolotlBucketLabs/DevTools/commit/ced366aefd00f3023100319bb69bc1d650a91ccc) | PHAR builds and plugin-loader validation. Its locked builder dependencies include Axolotl-MP and require the Axolotl-PM PHP extensions. Keep the workflow action and CLI on the same pin. |

The exact server and tool pins are defined by the build workflow and dependency lockfiles. Update this table only when those pins change.

## Protocol and resource-pack references

| Source | Use | Limits |
| --- | --- | --- |
| [Mojang Bedrock Protocol Docs](https://github.com/Mojang/bedrock-protocol-docs) | Versioned packet schemas and protocol changelogs. | Packet schemas do not define all inner custom-component NBT shapes or prove client behavior. |
| [Mojang Bedrock Schemas](https://github.com/Mojang/bedrock-schemas) and [Microsoft Creator documentation](https://learn.microsoft.com/minecraft/creator/) | Behavior-pack and resource-pack JSON, geometry, components, and authoring requirements. | Add-On formats do not establish network NBT or Axolotl-MP gameplay behavior. |
| [AxolotlBucketLabs BedrockData](https://github.com/AxolotlBucketLabs/BedrockData) | Versioned registry captures used to derive finite identifiers and captured component layouts. | A capture proves only the recorded server data. Keep its version distinct from the pinned Axolotl-MP and client versions. |
| [Microsoft Minecraft Samples](https://github.com/microsoft/minecraft-samples) | Source assets for examples. | Example attribution records the exact source revision and license. Do not auto-sync assets. |

## Consumer evidence

The [consumer ecosystem inventory](consumer-ecosystem.md) records selected projects, migration status, and verified use cases. Treat consumer code as evidence of usage, not as an API or protocol specification.
