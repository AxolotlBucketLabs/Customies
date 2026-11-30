# Testing Customies

Use the narrowest suite that exercises the changed boundary. Run `composer check` before committing. It includes PHPUnit unit tests, packet serialization checks, and the Axolotl-MP integration runner.

## Test locations

| Location | Purpose | Runner |
| --- | --- | --- |
| `tests/unit/` | Isolated API and value-object tests. | `composer run test` |
| `tests/integration/` | Axolotl-MP registry, lifecycle, persistence, and consumer interoperability checks. | `composer run test:integration` |
| `tests/protocol/` | Packet encoding and decoding with the BedrockProtocol version loaded by Axolotl-MP. | `composer run test:protocol` |
| `tests/scenarios/{items,blocks,entities,permutations,persistence}/` | Home for focused runtime scenarios in these domains. | Add an independent runner with each scenario. Shared multi-plugin cases remain in the integration runner until they have isolated fixtures. |
| `tests/scenarios/consumers/` | Golem login and packet checks with the pinned consumer plugin PHARs loaded together. | `composer run test:consumers` |
| `tests/scenarios/resource-packs/` | Resource pack archive loading and transfer metadata. | `composer run test:resource-pack` |

The integration runner currently combines several registry scenarios to verify shared state and cross-plugin behavior. Keep that coverage until a focused scenario can initialize its own runtime safely. Do not copy the same setup into several suites.

To add a consumer fixture, implement [`ConsumerIntegrationFixture`](../../tests/integration/ConsumerIntegrationFixture.php). Set both `CUSTOMIES_CONSUMER_AUTOLOAD` and `CUSTOMIES_CONSUMER_FIXTURE` before running `composer run test:integration`. The runner checks each returned entity identifier in Axolotl-MP's actor identifier packet.

See the [scenario directory guide](../../tests/scenarios/README.md) before adding a scenario-specific runner.

## Local checks

Install development dependencies and point tests at an Axolotl-MP source checkout with Composer dependencies installed:

```powershell
composer install
$env:AXOLOTL_POCKETMINE_ROOT = "C:/path/to/Axolotl-MP"
composer check
```

`composer check` runs strict Composer validation, PHP and Markdown lint, example validation, PHPStan at maximum level, PHPUnit, protocol round trips, and the Axolotl-MP integration runner. Use PHP 8.4 and PHP 8.5 for compatibility checks.

Build packs before running their loader check. Build the Customies PHAR with the pinned DevTools workflow before its plugin-loader check:

```powershell
composer run build:examples
composer run test:resource-pack
composer run test:phar
```

The pack loader checks manifests, pack identity, transfer bytes, and hashes. It does not render pack assets. Use a supported Bedrock client to verify client-side behavior, and record the client build and observed result in [`review-log.md`](review-log.md).

The consumer Golem scenario needs a Customies checkout, a plugin checkout for the test subject, and consumer PHAR paths. Set `GOLEM_SUBJECT_ROOT`, `GOLEM_WITH_PLUGINS`, and `GOLEM_POCKETMINE=axolotl-pm/PocketMine-MP@5.51.2`. Golem downloads that official release. If `GOLEM_POCKETMINE` is unset, the runner uses `PocketMine-MP.phar` under `AXOLOTL_POCKETMINE_ROOT`. Golem supports Linux and macOS. Run this scenario in Linux CI or WSL on Windows.

## Test evidence

Keep static analysis, unit tests, protocol serialization, server runtime checks, PHAR loading, resource pack loading, and client behavior as separate evidence levels. A packet round trip does not establish how a client interprets the fields. A server loader check does not establish rendering. Record exact versions, commands, outcomes, and remaining limits in [`review-log.md`](review-log.md). Do not report hosted CI as passing unless you inspect the GitHub Actions run.
