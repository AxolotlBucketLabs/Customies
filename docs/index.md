# Customies documentation

Customies registers server-side custom item, block, and entity identifiers through Axolotl-MP's dynamic content API. Client-side appearance still comes from a resource pack. The framework does not install behavior packs or implement arbitrary Bedrock Add-On components.

## Learn

- [Install Customies and register your first item](tutorials/quick-start.md).
- [Explore the complete consumer example](tutorials/showcase.md).
- [Understand the architecture and lifecycle](explanation/architecture.md).

## Build content

- [Register items](guides/items.md), [blocks and block states](guides/blocks.md), and [entities](guides/entities.md).
- [Build the client resource pack](guides/resource-packs.md).
- [Use creative groups and crafting recipes](guides/creative-and-crafting.md).
- [Persist custom item data](guides/persistence.md).

## Reference

- [Public API and registration contracts](reference/api.md).
- [Supported capabilities and evidence levels](reference/capabilities.md).
- [Troubleshooting](troubleshooting.md).
- [Bedrock protocol and runtime boundaries](bedrock-content-model.md).
- [Historical upstream issue and pull request reviews](upstream-customies-audit.md) and [closed unmerged pull requests](historical-customies-closed-pr-review.md).

## Runnable examples

- [QuickStart plugin](../examples/plugins/QuickStart/README.md) registers one icon-backed item.
- [Showcase plugin](../examples/plugins/Showcase/README.md) registers items, a stateful block, a recipe, and a client-rendered entity.
- [Example resource pack](../examples/packs/CustomiesExamples_RP/README.md) provides the client assets for both plugins.

## Evidence labels

The reference pages distinguish source-verified server behavior from client behavior tested in game. The item registry and creative-list path has limited real-client evidence for an earlier probe. The example pack, custom block rendering, item icons, entity rendering, and client crafting UI have not been verified with the supported client in this checkout.
