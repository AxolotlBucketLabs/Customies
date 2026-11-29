# Examples

These examples are first-party consumers of the public Customies API. They load during Axolotl-MP `STARTUP` and declare `Customies` as a hard dependency.

- [QuickStart](plugins/QuickStart/README.md) demonstrates registration and lookup for one data-driven item.
- [Showcase](plugins/Showcase/README.md) demonstrates server item classes, a custom block state, a crafting recipe, and an entity identifier.
- [CustomiesExamples resource pack](packs/CustomiesExamples_RP/README.md) supplies the client assets referenced by both plugins.

The PHP consumer registrations are included in the Axolotl-MP integration test and PHPStan analysis. The plugin PHARs are built and inspected in CI. The resource pack is statically validated and packaged. Client rendering and recipe UI for these new examples still require real-client testing.
