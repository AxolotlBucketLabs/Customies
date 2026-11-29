# Supported capabilities and version support

This table lists current Customies support. Bedrock Add-On features are not automatically available through server packets.

## Version support

The Axolotl-MP source baseline used for this integration targets Minecraft Bedrock `1.26.60` and protocol `2225`. The native dynamic content registry API is not in an accessible Axolotl-MP release, so a clean CI checkout cannot currently resolve the dependency. See the [maintenance review log](../maintenance/review-log.md) for source provenance and availability status.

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
