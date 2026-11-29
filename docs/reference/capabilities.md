# Supported capabilities and version support

This page describes the current Customies API, not every feature documented for Bedrock Add-Ons.

## Version support

The current Axolotl-MP analysis checkout is commit `f57fce93764fc0d22ec255771e9ccc623eb175a6` on the local `codex/custom-content-api` branch. Its source targets Minecraft Bedrock `1.26.60` and protocol `2225`. The native dynamic content registry change is not yet in a publicly accessible Axolotl-MP commit, so a clean CI checkout cannot currently resolve it.

Customies declares PHP `^8.4`, with PHP 8.4 and 8.5 as the intended runtimes. CI is configured for both versions. A successful local run on the two binaries is distinct from hosted GitHub Actions results.

## Capability status

| Capability | Current support | Evidence and limit |
| --- | --- | --- |
| Custom item IDs and serialization | Implemented | Source integration covers registry mapping and item packet round trips. |
| Item registry components | Partial | Outer NBT shape and packet serialization are checked. Every component schema and client effect is not implemented or verified. |
| Custom block IDs and state palettes | Implemented at server/protocol layer | Integration checks mapping, packet palette, state metadata order, and validation. Target-client placement and visuals remain unverified. |
| Custom block components | Partial | Customies transmits caller-provided palette NBT after outer validation. It does not offer typed builders or prove Add-On component equivalence. |
| Custom actor identifiers | Implemented at server/protocol layer | Integration confirms actor identifier packet contents. Custom client model and behavior pack AI are separate. |
| Server creative inventory entries | Implemented | Group identity reuse and ambiguity checks have integration coverage. Client localization and layout need client verification. |
| Server crafting recipes | Axolotl-MP capability | Integration builds and round-trips `CraftingDataPacket` with a custom item output. The client recipe UI is not covered by Customies. |
| Custom item classes such as food and tools | Server-side | Examples use native Axolotl-MP item subclasses. Client Add-On use animations or components are separate and unverified. |
| Custom armor | Server class and resource pack example | The example uses Axolotl-MP's `Armor` type and includes an attachable. Client armor rendering has not been verified. |
| Custom entity properties and server AI | Unsupported by Customies | The consumer owns server entity behavior. Client entity animations can be supplied in a resource pack, but Customies does not implement entity property or AI systems. |
| Behavior pack generation or loading | Unsupported | Customies does not build or distribute behavior packs. |
| Resource pack generation | Example tooling only | The repository includes 13 standalone example packs and a packager for those examples. Customies does not generate arbitrary consumer packs at runtime. |

## Experimental and client verification

Axolotl-MP marks data-driven items as an experiment in startup data. Exact client behavior may depend on Bedrock build, resource pack content, and client policy. The protocol field schema does not prove how an unknown or partially documented component is interpreted.

A prior real-client smoke test confirmed that a Bedrock 1.26.65 client using protocol 2225 connected to a 1.26.60 server and could find a probe item by identifier in creative search. Its icon was blank without a resource pack. This did not validate item component semantics, the example pack, custom block placement or rendering, entity rendering, or recipe UI.

## Dependency availability

Customies needs the Axolotl-MP source revision that introduces `DynamicContentRegistry`. The recorded commit exists in a local Axolotl-PM checkout but is not currently available from the public upstream remote. The Customies GitHub repository also has not been created. Local checks can use the local checkout, but hosted repository workflows cannot run until the dependency revision is available to GitHub Actions and the Customies repository itself is created.
