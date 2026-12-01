# Customies maintenance

This guide is the operating procedure for maintaining Customies. Read it before changing code, dependencies, protocol integration, examples, or build workflows. The [source registry](upstream-sources.md) explains what to monitor and why. The [consumer inventory](consumer-ecosystem.md) tracks real-world use cases, migration status, and dependency blockers. The [review log](review-log.md) records checked revisions, findings, and unresolved work. The machine-readable [CustomiesDevs issue and pull request snapshot](state/customiesdevs-review-state.json) supports incremental change detection.

## Project boundaries

Customies is a startup-loaded Axolotl-MP plugin. Axolotl-MP owns runtime IDs, item and block behavior, persistence, creative inventory state, and packet sending. BedrockProtocol owns wire packet structures and serialization. Customies owns its API and coordinates shared registries through public server APIs and guarded adapters for private mappings. It adds custom block palettes and entity identifiers at the outgoing packet boundary. Resource packs own client textures, geometry, animations, and rendering definitions.

```mermaid
flowchart LR
    Consumer["Consumer plugins"] -->|register during STARTUP| Customies["Customies API"]
    Customies -->|native registry calls| Axolotl["Axolotl-MP"]
    Axolotl -->|packet objects| Protocol["BedrockProtocol"]
    Protocol -->|Bedrock wire data| Client["Minecraft Bedrock client"]
    Pack["Consumer resource pack"] -->|client assets| Client
    Consumer -->|server gameplay behavior| Axolotl
```

Start by checking [architecture](../explanation/architecture.md) and [capability evidence](../reference/capabilities.md). Put a fix in the layer that owns the behavior. A successful Customies test cannot establish that an undocumented client component renders correctly.

## Maintenance cycle

Follow the same cycle for each coherent finding. Keep investigations narrow and update the tracking record before moving a checkpoint.

```mermaid
flowchart TD
    Records["Read maintenance and audit records"] --> Revisions["Inspect working trees and pinned revisions"]
    Revisions --> Delta["Find upstream changes since reviewed checkpoints"]
    Delta --> Evidence["Read source diffs, discussions, protocol docs, and reproductions"]
    Evidence --> Decision{"Applies to current architecture?"}
    Decision -->|No| Record["Record evidence and disposition"]
    Decision -->|Yes| Fix["Implement at the owning layer"]
    Fix --> Coverage["Update tests, docs, examples, or packs"]
    Coverage --> Checks["Run local quality and runtime checks"]
    Checks --> Commit["Update checkpoints and make an atomic commit"]
    Record --> Commit
```

For each review:

1. Read this page, the source registry, the review log, and relevant audit records. Check for unresolved findings before starting a duplicate investigation.
2. Inspect `git status`, branches, remotes, and exact dependency revisions for Customies and every affected checkout. Preserve unrelated work. Confirm the checked-out server APIs rather than guessing from a released PocketMine-MP version.
3. Compare the current source and dependency revisions to the last successfully reviewed checkpoint. Use the upstream metadata snapshot only to find possible changes. An observed tip is not a reviewed checkpoint.
4. Inspect relevant release notes, tags, commits, code diffs, issues, pull requests, discussions, reviews, and reproductions. Check updates to previously reviewed issues and pull requests, including changed status, new commits, and comments.
5. Evaluate each idea against the current Axolotl-MP source, BedrockProtocol wire model, supported Bedrock versions, client behavior evidence, and actual consumer use cases. Merged code is not automatically correct, and closed code is not automatically without value.
6. Decide whether the finding is a Customies issue, a server issue, a protocol issue, client-side resource work, unsupported behavior, or insufficiently evidenced. Record a reason for declines and uncertainty.
7. Implement only justified changes. Add regression coverage, then update docs, examples, or resource packs affected by the change. Preserve asset notices and source revisions.
8. Run the applicable local checks below, inspect every changed file, and record exact results. Keep static checks, automated tests, server runtime checks, and real-client checks distinct.
9. Update the review log and metadata snapshot only through the changes successfully investigated. Commit the coherent unit with a Conventional Commit message. Commit cross-repository changes in dependency order and reference the required revisions. Do not push without explicit authorization.

Do not bulk-synchronize or cherry-pick upstream code. Do not repeat a full historical audit unless new evidence, a changed architecture, or an unresolved finding makes it useful.

## Quality gates

Use the [testing guide](testing.md) for suite locations, local commands, and evidence boundaries.

Customies targets PHP 8.4. PHPStan must stay at `level: max` with zero errors. Do not add a baseline, error suppression, misleading type assertion, or exclusion to make analysis pass.

Install development dependencies and set the server checkout used by local analysis and integration tests:

```powershell
composer install
$env:AXOLOTL_POCKETMINE_ROOT = "C:/path/to/Axolotl-MP"
composer check
composer run test:resource-pack
composer run test:phar
composer run build:examples
```

The core `check` script validates Composer metadata, lints PHP and Markdown, runs PHPStan at maximum level, executes PHPUnit, checks packet serialization, and runs Axolotl-MP integration tests. Resource-pack, PHAR-loader, and example packaging checks are separate scripts. Run the checks with PHP 8.4. Consult [`composer.json`](../../composer.json) and [the build workflow](../../.github/workflows/build.yml) when a command or workflow changes.

Consumer plugin CI does not need a PHPUnit or Customies API conformance suite. Keep consumer tests only for nontrivial plugin-owned logic or demonstrated regressions. Consumer quality gates are PHP 8.4, PHPStan at maximum level, and the DevTools PHAR build.

DevTools is a pinned build-time tool. Keep its workflow action and CLI revision aligned, use the supported plugin packaging flow, and validate the resulting PHAR through Axolotl-MP's plugin loader. Do not package Customies as an injected virion because shared registries and lifecycle state belong to one loaded plugin instance.

The hosted workflow checks out unmodified official Axolotl-MP at commit [`6726c0e`](https://github.com/axolotl-pm/PocketMine-MP/commit/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd). This baseline does not expose a unified custom-content registry. Customies uses guarded adapters for the required server mappings and synchronizes custom block handlers to async workers. Review server internals before changing the pin. Local checks do not establish hosted CI success.

## Protocol and release changes

When Minecraft Bedrock or a dependency changes:

1. Record the Bedrock game version, protocol number, Axolotl-MP commit, BedrockProtocol commit or package version, and client build under review.
2. Read the versioned Mojang protocol documentation and changelog. Compare packet schemas and semantics with BedrockProtocol source. Use Add-On schemas and creator docs for pack JSON only. They are not proof of network NBT shape.
3. Trace each affected field through BedrockProtocol, Axolotl-MP's native registry and lifecycle, Customies, then the client-facing example pack. Put fixes at the lowest correct layer.
4. Test serializer round trips and boundary cases. Run integration tests against the exact server revision, then exercise a real client for any client interpretation or rendering claim. Keep protocol compatibility separate from same-number protocol claims.
5. Update dependency pins only after understanding the change. Add compatibility coverage and update the capability matrix, source review record, and supported-version documentation.

Apply the same source-first process to PHP, Composer, PHPStan, PHPUnit, DevTools, and GitHub Actions updates. Review security advisories promptly. Avoid updating pinned tools solely because a newer tag exists.

## Tracking rules

`review-log.md` is the durable human-readable record. It stores evidence, exact reviewed revisions, decisions, limitations, and next actions. The JSON snapshot stores upstream issue and pull request metadata such as update time, status, comment and submitted review counts, commit count, and PR head SHA. Compare these fields on a later review to identify candidates for re-reading.

For each successful source review, record the exact repository, branch or release channel, reviewed commit SHA or documentation version, review date, topics covered, and outcome. Track commits, releases, issues, pull requests, and documentation independently when their checkpoints differ. If no exact commit was reviewed, leave the commit checkpoint unset. If a source cannot be accessed, record that instead of moving the checkpoint.

Issue and pull request status labels describe the last documented technical disposition. When an item's `updatedAt`, state, comment count, submitted review count, head SHA, commit count, or review comment count changes, reopen the finding and inspect the changed material. Do not mark it reviewed just by refreshing JSON. Preserve unavailable references and old dispositions when an upstream record no longer resolves. A history rewrite requires checking ancestry and old/new SHAs before replacing a checkpoint.

Use these dispositions consistently: `Reviewed - no action required`, `Already implemented`, `Already resolved`, `Confirmed defect`, `Improvement implemented`, `Pending investigation`, `Pending implementation`, `Partially applicable`, `Not applicable`, `Rejected with technical justification`, and `Blocked or unverified`. State the evidence level and owner of unresolved work.

## Documentation and examples

Keep the root README, [`docs/`](../index.md), public API references, and [independent examples](../../examples/README.md) aligned with source. Each example should remain independently installable and should use public APIs. Resource packs and server plugins are separate responsibilities. Use GitHub-compatible Mermaid when a diagram clarifies lifecycle, architecture, or data flow. Check diagrams against source after architectural changes.

Customies maintainers own these repository docs. Review public API and examples when code changes, review version claims for every supported release, and check this source registry and outstanding review log at least quarterly. Keep historical audits as evidence records rather than copying their findings into current API reference pages.

The tutorial guides, reference pages, architecture explanation, and maintenance how-to each have a distinct purpose. Keep the current API and capability matrix as the canonical description of support. Link to research records instead of duplicating their detailed issue and pull request findings.

Only redistribute assets whose licenses permit the intended use. Retain notices, source paths, revisions, modifications, and attribution in each affected pack's `ASSET_ATTRIBUTION.md`, linked from the [example index](../../examples/README.md). Do not infer an artwork license from a public repository or code license.
