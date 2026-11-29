# Maintenance review log

This file records evidence and checkpoints that future maintainers can resume. Entries state what was actually inspected. An observed version, API response, or branch tip is not automatically a reviewed code checkpoint.

## Current baseline

Last updated: 2026-11-29.

| Repository or source | Reviewed checkpoint | Finding or remaining work |
| --- | --- | --- |
| Customies local repository | `main`, commit `2aec47fceb01f0904c5c49b8ab3e27c1b8a673fd` at the start of this maintenance task. | This task adds the maintenance procedures and registry. The target GitHub repository `AxolotlBucketLabs/Customies` did not resolve as a public repository when checked. Local history remains authoritative until publication is separately authorized. |
| Axolotl-MP | Local `codex/custom-content-api`, commit `f57fce93764fc0d22ec255771e9ccc623eb175a6`. | Source used for Customies integration and prior API reviews. This commit was not accessible from the public upstream when checked. A clean public CI checkout cannot use this dependency yet. Do not substitute a released server version that lacks the native API. |
| BedrockProtocol | Axolotl-MP lockfile pin `64.0.0+bedrock-1.26.60`, commit `f9d8b40da3940cef8242b0da34ba41fe49ea7364`. | No separate BedrockProtocol checkout was present in the current worktree. Version `64.0.1` was observed with a release note about list-payload packet limits. Pending work: inspect its exact diff and test whether item registry or block palette payloads are affected before considering an update. |
| AxolotlBucketLabs/DevTools | Workflow and local CLI pin `c2eb715205a9dcb485a4ecabd17512f32f24d5d7`, tag `v4.1.1`. | Build and PHAR loader path is documented in the existing workflow. `v4.1.2` and `v4.1.3` are newer. Their observed release notes concern reusable workflows, which are not the current plugin action path. Review the full release diff before updating the pin. |
| Minecraft Bedrock | Axolotl-MP source and lockfile identify Bedrock `1.26.60`, protocol `2225`. | Mojang's stable protocol documentation showed `1.26.66`, also protocol `2225`, on 2026-11-29. Compare versioned schema and packet changes before claiming compatibility. The prior 1.26.65 client probe verified only connection and creative search visibility for a probe item. |
| Mojang protocol documentation | Versioned 1.26.60 packet docs used in previous analysis. Stable docs release `1.26.66` observed 2026-11-29. | The newer docs need a scoped diff against the packets Customies uses. A matching protocol integer does not prove unchanged client behavior. |
| Microsoft Minecraft Samples | Example asset source commit `5e04b6f719c316b0611f569af0cab7d6e9a2fb26`, recorded in pack attribution. | Existing examples cite their asset inputs and notices. Do not auto-sync. Recheck individual file licenses and source paths for each asset change. |

## CustomiesDevs issue and pull request review

The full technical findings are recorded in [upstream-customies-audit.md](../upstream-customies-audit.md). The complete individual review of closed unmerged pull requests is in [historical-customies-closed-pr-review.md](../historical-customies-closed-pr-review.md).

On 2026-11-29, an authenticated GitHub API listing contained 53 issue records, 16 open and 37 closed, plus 69 pull requests, 5 open, 35 merged, and 29 closed without merging. A prior audit incorrectly called the 86 issue references in its index 86 issue records. Exactly 53 of those IDs correspond to current issue records. The other 33 do not resolve as current issue or pull request records through the API. Their existence or deletion cannot be determined from that observation. They are retained separately as unresolvable historical references with their prior classifications.

The [metadata snapshot](state/customiesdevs-review-state.json) records each current issue and pull request's state, `updatedAt`, comment counts, submitted review counts, PR head SHA, and commit count. Its final metadata capture was `2026-11-29T09:22:27Z`. The snapshot is for future change detection and is not a review checkpoint. It does not preserve full comment bodies or review text. Reopen any record whose metadata changes and read the changed discussion, commits, diff, and reviews before updating its disposition.

The prior issue/PR audit says the upstream `master` tip observed then was `b1aa5e62364262b871976d05d20c99618bd9572a`. The exact last fully reviewed commit was not recorded. The current snapshot repeats that observed SHA, but `reviewedThroughSha` is intentionally `null`. A future agent must inspect commit history and establish a new reviewed cursor rather than treating the observed tip as reviewed.

### Issue audit correction

The current 53 issues are classified in the JSON snapshot. The old audit's historical issue index is being corrected alongside this maintenance system. Ten current reports were classified as already resolved, two as valid improvements implemented, twenty-five as partially applicable, two as not applicable, and fourteen as unverified. These dispositions describe the previous investigation. They must be reopened if issue metadata or technical evidence changes.

### Open investigations

- Review the full `BedrockProtocol` `64.0.1` diff for packet list payload limits. Determine whether Customies registry packet sizes can approach the new limits and add a bounded-payload regression test if the change applies.
- Compare Mojang's Bedrock `1.26.66` protocol docs with the currently integrated `1.26.60` packet path. Same protocol `2225` is not sufficient compatibility evidence.
- Publish or otherwise make the exact Axolotl-MP native registry revision available to a clean CI checkout before treating hosted CI as actionable. Do not claim hosted CI success while the dependency is inaccessible.
- Obtain a reproducible real-client test for the example resource packs, item components, custom block placement and visuals, entity rendering, creative presentation, and recipe UI. Existing source and loader checks do not verify these client behaviors.
- When the Customies GitHub repository is created or becomes accessible, check its remote default branch and preserve the current local commit history when configuring the remote workflow.

## Review record format

For each future entry, include the date, source, branch or release channel, exact before and after SHAs or versions, areas inspected, findings with references, disposition, implementation commit, tests and runtime evidence, and the next checkpoint. Keep technical evidence separate from assumptions. For unavailable sources, record the attempted source and leave its checkpoint unchanged.

Use status labels defined in [the maintenance procedure](README.md#tracking-rules). Update the source registry when a project's priority, availability, or technical value changes. Avoid adding empty review records for sources with no meaningful change.
