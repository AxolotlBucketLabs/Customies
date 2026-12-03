# Testing Customies

Test Customies contracts and demonstrated regressions. Run the core check before committing.

## Customies core

| Location | Purpose | Runner |
| --- | --- | --- |
| `tests/unit/` | Customies-owned APIs, definitions, and regressions. | `composer run test` |
| `tests/integration/` | Registries, lifecycle, persistence, and shared consumer behavior on Axolotl-MP. | `composer run test:integration` |
| `tests/protocol/` | Packet encoding and decoding with the BedrockProtocol version used by Axolotl-MP. | `composer run test:protocol` |
| `tests/scenarios/resource-packs/` | Resource pack archive loading and transfer metadata. | `composer run test:resource-pack` |

`composer check` runs strict Composer validation, PER-CS formatting checks, PHP syntax checks, Markdown and example validation, PHPStan at maximum level, PHPUnit, protocol round trips, and the Axolotl-MP integration runner. Run it with PHP 8.4.

Keep unit and integration coverage focused on behavior owned by Customies. A consumer fixture is appropriate when it exposes a concrete core regression or interoperability case that the existing examples cannot represent. Do not add fixtures just to prove a consumer can call a dependency API or declare static content.

## Consumer plugins

Consumer plugins own gameplay logic, not Customies API conformance. Keep tests only for nontrivial plugin-owned behavior, such as state transitions, persistence, parsing, allocation, or a demonstrated regression. Do not test that a dependency method exists, that a static item or component declaration has a specific value, or that a registration count matches a fixture.

Consumer tests are optional and are not part of the mandatory quality workflow. The required gates are PHP 8.4, PHPStan at `level: max`, and a successful DevTools PHAR build. Keep each consumer's CI focused on those checks and any required source or asset build. Run an optional unit suite locally when changing the behavior it covers.

## Local core checks

Install development dependencies and point tests at an Axolotl-MP source checkout with Composer dependencies installed:

```powershell
composer install
$env:AXOLOTL_POCKETMINE_ROOT = "C:/path/to/Axolotl-MP"
composer run style:check
composer check
```

Use `composer run style:fix` after editing PHP to apply the configured PER-CS 3.0 rules. Review the resulting diff before committing.

Build example packs before running their loader check. Build the Customies PHAR with the pinned DevTools workflow before its plugin-loader check:

```powershell
composer run build:examples
composer run test:resource-pack
composer run test:phar
```

The pack loader checks manifests, pack identity, transfer bytes, and hashes. It does not render pack assets. Use a supported Bedrock client to verify client-side behavior, and record the client build and observed result in [`review-log.md`](review-log.md).

Use BedrockDebugProxy only to investigate a specific protocol defect that packet round trips and source integration tests cannot resolve. Record the capture, protocol version, server revision, and conclusion in the maintenance review log.

Keep static analysis, unit tests, protocol serialization, server runtime checks, PHAR loading, resource pack loading, and client behavior as separate evidence levels. A packet round trip does not establish how a client interprets the fields. A server loader check does not establish rendering. Record exact versions, commands, outcomes, and remaining limits in [`review-log.md`](review-log.md). Do not report hosted CI as passing unless you inspect the GitHub Actions run.
