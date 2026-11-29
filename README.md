# Customies

Customies registers custom Bedrock blocks, items, and entity identifiers for Axolotl-MP. It uses the server's dynamic content registry API so block states, item IDs, palettes, and entity identifiers share one validated registration path.

## Documentation and examples

- Start with the [documentation index](docs/index.md) for installation, tutorials, API reference, protocol boundaries, and troubleshooting.
- Follow the [quick-start tutorial](docs/tutorials/quick-start.md) to register a custom item.
- Build the [QuickStart plugin](examples/plugins/QuickStart/README.md) or the multi-feature [Showcase plugin](examples/plugins/Showcase/README.md).
- Install the complete [example resource pack](examples/packs/CustomiesExamples_RP/README.md) for matching client assets.
- Review [supported capabilities and evidence](docs/reference/capabilities.md) before relying on a feature in a release.

Customies is a plugin that exposes a registration API to other plugins. It does not generate resource packs. Clients need a resource pack that defines the custom blocks, item components, and entity assets used by your plugins.

For the protocol and runtime boundaries behind these APIs, see [Bedrock custom content](docs/bedrock-content-model.md).

The review of historical upstream reports and proposals is recorded in [the upstream Customies audit](docs/upstream-customies-audit.md).

## Requirements

- Axolotl-MP with the native dynamic content registry API.
- PHP 8.4 or PHP 8.5.
- Customies and every plugin that registers content must load during `STARTUP`.

The native registry API is not part of a released Axolotl-MP version yet. Local integration checks and CI must use a matching Axolotl-MP source revision that includes the API.

## Installation

Install the Customies plugin folder or PHAR in the server's `plugins/` directory. Add `Customies` to the `depend` list of each plugin that uses its API. Set those plugins to load during `STARTUP` so registrations finish before world data is loaded.

Declare the dependency in the consuming plugin's `plugin.yml`:

```yaml
depend:
  - Customies
load: STARTUP
```

Read the shared API from the plugin manager after dependencies have been enabled, then register content in the consumer's `onEnable()` method:

```php
$customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
if(!$customies instanceof \AxolotlBucketLabs\Customies\Customies){
    throw new \LogicException("Customies is required");
}

// Register items, blocks, or entities here.
```

Every consumer talks to the same plugin instance and registries. This lets reward and inventory plugins resolve custom identifiers registered by other plugins.

## Registering items

Register an item with a factory that accepts the server-assigned item type ID and a callback that creates its Bedrock item registry data.

```php
$customies->getItems()->register(
    identifier: "example:topaz",
    factory: static fn(int $typeId) => new Item(new ItemIdentifier($typeId), "Topaz"),
    componentDataFactory: static function(int $typeId, Item $item) : CompoundTag{
        $components = CompoundTag::create();
        $components->setTag("minecraft:icon", CompoundTag::create()->setString("texture", "topaz"));
        $components->setTag("item_properties", CompoundTag::create());
        return CompoundTag::create()
            ->setTag("components", $components)
            ->setInt("id", $typeId)
            ->setString("name", "example:topaz");
    }
);
```

Providing `componentDataFactory` marks the item as data driven and selects Bedrock's data driven item version. Omitting it registers a legacy item entry. The callback returns the NBT payload used by the Bedrock item registry packet. The identifier, numeric ID, and item factory must refer to the same item. Customies registers item serialization, parsing, and network translation together.

Item component NBT describes client behavior. It does not change the server-side `Item` implementation. If `minecraft:max_stack_size` sets a limit below the server default, return an item class that overrides `getMaxStackSize()` to the same limit. A cooldown component also does not enforce a server cooldown by itself. Axolotl-MP's `Player::resetItemCooldown()` applies the server cooldown and sends the corresponding packet to the client.

Customies preserves item named NBT and durability damage. If an item uses additional saved metadata outside its named NBT, provide both `serializeData` and `deserializeData` callbacks that convert between the item and `SavedItemData`. Customies runs the callbacks on the factory's default item during registration and checks that they preserve its class, type ID, identifier, and serialized data.

Other plugins can resolve an item registered by any consumer through the shared Customies plugin. `tryGet()` returns `null` for an unknown identifier, while `get()` throws `InvalidArgumentException`.

```php
$reward = $customies->getItems()->tryGet($configuredIdentifier);
if($reward !== null){
    $reward->setCount($configuredAmount);
}
```

Both methods return a fresh item instance. The amount must be positive.

To show the item in the server creative inventory, pass a `CreativeInventoryInfo` with a `CreativeCategory`, an optional group name, and an optional group icon. Include matching creative category data in the client item components when the resource pack requires it.

Customies reuses a creative group with the same exact name and category, including a native group whose name is a translation key. Items and blocks registered through one Customies instance therefore appear under the same client group. If the inventory already contains multiple distinct groups with that name and category, registration fails as ambiguous. A supplied group icon must match the resolved group's icon. A new group uses the supplied icon or the first registered item's icon.

## Registering blocks

Register a block with a factory, a state serializer, a state deserializer, and its Bedrock block palette data.

```php
$customies->getBlocks()->register(
    identifier: "example:topaz_block",
    factory: static fn(int $typeId) => new TopazBlock($typeId),
    serializeState: static fn(Block $block) => BlockStateData::current("example:topaz_block", []),
    deserializeState: static fn(int $typeId, BlockStateReader $state) => new TopazBlock($typeId),
    paletteData: $topazBlockPaletteData
);
```

The state serializer must return a unique `BlockStateData` for every state produced by `Block::generateStatePermutations()`. The factory's initial block state must be one of those generated permutations because Customies uses it as the default block and parser prototype. The deserializer must restore the exact runtime state using the same block type ID and consume every serialized property. For blocks with multiple states, pass `clientStateOrder` as an ordered list of those serialized states in the order exposed by the Bedrock block definition. This order also determines each state's recipe metadata. Customies checks that this list covers every generated state exactly once and that serialization round trips through the deserializer. `paletteData` is the compound tag for a Bedrock `BlockPaletteEntry`, including its block components, properties, and permutations. Axolotl-MP currently sends indexed block network IDs. It groups block states using Bedrock's FNV-1 64 block-name order and keeps each custom block's states in `clientStateOrder`. These network IDs are transient and must not be persisted. Axolotl-MP persists block identifiers and state properties, so keep identifiers stable after a block is placed. Custom block item network IDs are allocated independently from block type IDs.

The palette property names, enum values, and possible combinations must exactly match the states produced by the serializer. Bedrock block state names must be namespaced, and values must use boolean, numeric, or string NBT tags.

Registering a block also registers its placeable item mapping. The server keeps its collision, light, and world behavior in the supplied `Block` implementation.

Client block components and server block behavior are separate inputs. For example, a palette friction component does not set the server block's `getFrictionFactor()`. Keep client physics data and server block behavior aligned when both affect the same interaction.

## Registering entities

Register an entity class, its Bedrock identifier, optional behavior identifier, save names, and an `EntityFactory` creation callback. The identifier must match the class's `Entity::getNetworkTypeId()` because Axolotl-MP sends that value in `AddActorPacket` after advertising the registered identifiers at world start. The creation callback must return an instance of the exact registered class so world save identifiers remain valid. Pass save names as a non-empty list. Its first value becomes the canonical world-save identifier and later values act as load aliases.

```php
$customies->getEntities()->register(
    identifier: "example:topaz_golem",
    behaviorIdentifier: "",
    className: TopazGolem::class,
    creationFunction: static fn(World $world, CompoundTag $nbt) => TopazGolem::fromNbt($world, $nbt),
    saveNames: ["example:topaz_golem"]
);
```

## Registration rules

- Use lowercase namespaced identifiers such as `example:topaz`.
- Keep item, block, and entity identifiers stable after they appear in saved worlds or player data.
- Register every custom type during `STARTUP`. The server closes registration before loading worlds and rejects later changes.
- Supply explicit `clientStateOrder` values for every multi-state block so server state IDs and recipe metadata match the order in the client block definition.
- Keep each identifier, factory, serializer, deserializer, and client resource definition synchronized.
- Do not reuse built-in or previously registered identifiers. Let the server allocate runtime IDs.
- Register all state permutations before any client joins. A server restart is required after changing registrations.

## Integration test

The integration test boots the matching Axolotl-MP classes and checks cross-consumer item lookup, protocol item versions, item serialization, single and multi-state blocks, rejection of invalid registrations, block network mapping, entity registry packets, example item classes, and custom recipe packet encoding and decoding. Set `AXOLOTL_POCKETMINE_ROOT` to the exact Axolotl-MP checkout you want to test, with its production Composer dependencies installed, then run:

```powershell
$env:AXOLOTL_POCKETMINE_ROOT = "C:/path/to/Axolotl-MP"
php tests/integration.php
```

## Local development checks

Use PHP 8.4 or 8.5, Composer 2, and the PHP extensions `dom`, `hash`, `json`, `mbstring`, `phar`, `tokenizer`, `xmlwriter`, `yaml`, `zip`, and `zlib`. Install the locked development dependencies with `composer install`.

`composer check` validates the Composer manifest and lock, lints first-party PHP and PHP snippets in Markdown, checks example metadata and resources, runs the texture source consistency check, runs PHPStan at `level: max`, runs PHPUnit, and executes Axolotl-MP integration checks. PHPStan analyzes `src/`, `tests/`, `tools/`, and plugin examples. The analysis bootstrap requires `AXOLOTL_POCKETMINE_ROOT` to point to the selected server checkout.

```powershell
$env:AXOLOTL_POCKETMINE_ROOT = "C:/path/to/Axolotl-MP"
composer install --working-dir="$env:AXOLOTL_POCKETMINE_ROOT" --no-dev --no-scripts --no-plugins
composer install
composer check
composer run build:examples
composer run test:resource-pack
```

The Composer platform is pinned to PHP 8.4.0 so dependency resolution cannot introduce a PHP 8.5-only package. `composer check-platform-reqs` verifies the actual PHP runtime and extensions. Run `composer check` once with each supported PHP executable to reproduce the CI matrix.

## DevTools PHAR build

Customies uses the official `AxolotlBucketLabs/DevTools` v4.1.1 build action, pinned to commit `c2eb715205a9dcb485a4ecabd17512f32f24d5d7`. DevTools is build tooling, not a Customies runtime dependency. Customies has no Composer runtime packages to bundle.

For a local build, check out DevTools v4.1.1 and run its CLI from the Customies project root. The same command is used by the CI build action.

```powershell
$devTools = "C:/path/to/DevTools"
php -d phar.readonly=0 "$devTools/bin/devtools.php" build --project="$((Get-Location).Path)" --out=build --json
php "$devTools/bin/devtools.php" inspect --project="$((Get-Location).Path)" --artifact="build/Customies.phar" --json
$env:CUSTOMIES_PHAR = "build/Customies.phar"
composer run test:phar
```

The inspect command validates the PHAR signature, manifest, main entry, and hash without executing plugin code. The PHAR smoke check loads the artifact through Axolotl-MP's `PharPluginLoader`, verifies its `STARTUP` metadata, loads the main class, and initializes all three shared registries.

The [QuickStart](examples/plugins/QuickStart/README.md) and [Showcase](examples/plugins/Showcase/README.md) pages include the standalone DevTools commands for their consumer PHARs. The pack smoke test asks Axolotl-MP's zipped pack loader to parse the manifest and verify the complete archive bytes and transfer hash. It does not verify client visuals.

## Continuous integration

GitHub Actions runs the required checks on PHP 8.4 and PHP 8.5. It validates Composer and platform requirements, lints PHP, Markdown and examples, runs maximum-level PHPStan, executes PHPUnit and Axolotl-MP integration checks, builds the core and consumer plugins with DevTools, packages and validates the example resource pack with Axolotl-MP's loader, inspects and loads the PHARs, then uploads the artifacts with build metadata. Action references and Composer packages are locked. Dependabot proposes weekly updates for both ecosystems.

Set the repository Actions variable `AXOLOTL_PM_ANALYSIS_REF` to a public, full 40-character Axolotl-MP commit SHA containing the native dynamic content registry API. A manual workflow run can provide the same SHA as `axolotl_ref`. The workflow fails if this required dependency is missing or is not an exact commit SHA. It does not silently skip server-aware checks. This project does not publish or modify the Axolotl-MP repository.

Customies is licensed under the MIT License.
