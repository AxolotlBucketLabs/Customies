# Customies maintenance

This guide is the operating procedure for dependency, Axolotl-MP integration, protocol, example, and build-workflow changes. The [source registry](upstream-sources.md) lists authoritative dependencies and references. The [consumer inventory](consumer-ecosystem.md) tracks real use cases and migration status. The [review log](review-log.md) records source checkpoints, verification evidence, and unresolved constraints. Read only the records relevant to the change. Routine API changes can start from the affected contract, example, and focused tests.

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
    Records["Read relevant source and review records"] --> Revisions["Inspect working trees and pinned revisions"]
    Revisions --> Delta["Find upstream changes since reviewed checkpoints"]
    Delta --> Evidence["Read source diffs, discussions, protocol docs, and reproductions"]
    Evidence --> Decision{"Applies to current architecture?"}
    Decision -->|No| Record["Record evidence when future work needs it"]
    Decision -->|Yes| Fix["Implement at the owning layer"]
    Fix --> Coverage["Update tests, docs, examples, or packs"]
    Coverage --> Checks["Run local quality and runtime checks"]
    Checks --> Commit["Update relevant checkpoints and commit the change"]
    Record --> Commit
```

For each review:

1. Read this page, the relevant source-registry entries, and matching review-log sections. Check their unresolved findings before starting duplicate work.
2. Inspect `git status`, branches, remotes, and exact dependency revisions for Customies and every affected checkout. Preserve unrelated work. Confirm the checked-out server APIs rather than guessing from a released PocketMine-MP version.
3. Compare current source and dependency revisions to the last reviewed checkpoint. An observed upstream tip is not a reviewed checkpoint.
4. Inspect relevant release notes, tags, commits, code diffs, issues, pull requests, discussions, reviews, and reproductions. Check updates to previously reviewed issues and pull requests, including changed status, new commits, and comments.
5. Evaluate each idea against the current Axolotl-MP source, BedrockProtocol wire model, supported Bedrock versions, client behavior evidence, and actual consumer use cases. Merged code is not automatically correct, and closed code is not automatically without value.
6. Decide whether the finding is a Customies issue, a server issue, a protocol issue, client-side resource work, unsupported behavior, or insufficiently evidenced. Record a reason for declines and uncertainty.
7. Implement only justified changes. Add regression coverage, then update docs, examples, or resource packs affected by the change. Preserve asset notices and source revisions.
8. Run the applicable local checks below, inspect every changed file, and record exact results. Keep static checks, automated tests, server runtime checks, and real-client checks distinct.
9. Update the review log only with evidence future maintenance needs. Commit the coherent unit with a Conventional Commit message. Commit cross-repository changes in dependency order and reference the required revisions. Do not push without explicit authorization.

Do not bulk-synchronize or cherry-pick upstream code. Do not repeat a full historical audit unless new evidence, a changed architecture, or an unresolved finding makes it useful.

## Quality gates

Use the [testing guide](testing.md) for commands, test ownership, and evidence boundaries. Keep Customies as a standalone plugin rather than an injected virion because its registries and lifecycle state belong to one loaded instance.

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

`review-log.md` is the durable record for source revisions, decisions, validation evidence, and unresolved constraints that affect future work. Keep it concise and remove entries when they no longer guide maintenance.

For each successful source review, record the exact repository, branch or release channel, reviewed commit SHA or documentation version, review date, topics covered, and outcome. Track commits, releases, issues, pull requests, and documentation independently when their checkpoints differ. If no exact commit was reviewed, leave the commit checkpoint unset. If a source cannot be accessed, record that instead of moving the checkpoint.

When an upstream issue, pull request, or source change is relevant, inspect its current discussion and code. Do not infer a technical review from metadata alone. Leave an exact revision unset when it was not checked.

## Documentation and examples

Keep the root README, [`docs/`](../index.md), public API references, and [independent examples](../../examples/README.md) aligned with source. Each example should remain independently installable and should use public APIs. Resource packs and server plugins are separate responsibilities. Use GitHub-compatible Mermaid when a diagram clarifies lifecycle, architecture, or data flow. Check diagrams against source after architectural changes.

Customies maintainers own these repository docs. Review public API and examples when code changes, and verify version claims against the supported release. Check the source registry and current review-log entries when a dependency or protocol surface changes.

The tutorial guides, reference pages, architecture explanation, and maintenance how-to each have a distinct purpose. Keep the API and capability matrix as the canonical description of support. Remove completed plans and one-off research when they no longer guide implementation.

Only redistribute assets whose licenses permit the intended use. Retain notices, source paths, revisions, modifications, and attribution in each affected pack's `ASSET_ATTRIBUTION.md`, linked from the [example index](../../examples/README.md). Do not infer an artwork license from a public repository or code license.
