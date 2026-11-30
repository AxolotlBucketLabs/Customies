# Architecture and lifecycle

Customies is a single Axolotl-MP `STARTUP` plugin. Consumer plugins register through shared item, block, and entity registries. The registries use public server APIs where available and guarded adapters for private mappings that official Axolotl-MP does not expose.

```mermaid
flowchart TB
    subgraph Server["Axolotl-MP server"]
        Consumer["Consumer plugins"] -->|register during STARTUP| Customies["Customies shared API"]
        Customies --> Items["ItemRegistry"]
        Customies --> Blocks["BlockRegistry"]
        Customies --> Entities["EntityRegistry"]
        Items --> Native["Axolotl-MP public APIs"]
        Blocks --> Native
        Entities --> Native
        Items --> Adapters["Guarded registry adapters"]
        Blocks --> Adapters
        Entities --> Adapters
        Adapters --> Native
        PackManager["Resource pack manager"] --> Pack["Configured resource packs"]
    end

    subgraph Client["Bedrock client"]
        Registries["Runtime item IDs, block palette, actor identifiers"]
        Assets["Textures, geometry, localization, and rendering"]
    end

    Native -->|startup packet event| Customies
    Customies -->|custom palette and actor identifiers| Registries
    Pack -->|resource pack transfer| Assets
    Registries -.->|matching identifiers| Assets
```

Customies does not maintain a second server registry or require modified Axolotl-MP. Small reflection adapters update shared server registries and check expected property types before use. Consumers share one registration lifecycle and registry set.

The protocol and resource pack paths are separate. A resource pack supplies client presentation. It does not register server behavior, runtime IDs, block states, or entity factories.

## Registration window

Customies keeps registration open during plugin startup. It closes the window when the server first sends a content initialization packet. Consumer plugins must finish registration during `STARTUP`, before that transition.

```mermaid
stateDiagram-v2
    [*] --> Open
    Open --> Open: Consumer registers during STARTUP
    Open --> Closed: First content initialization packet
    Closed --> Closed: Late registration throws LogicException
```

## Startup order

Customies and its consumers use `load: STARTUP`. A consumer declares `depend: [Customies]`, retrieves the plugin from the manager in `onEnable()`, and completes registration before the server sends startup content packets. Customies adds block palette and entity identifier data at the packet boundary. A late registration throws instead of silently changing only some clients' view of the world.

Changing registered identifiers or state order requires a server restart. Keep identifier strings stable after they appear in saved player or world data.

## Responsibility boundaries

| Layer | Responsibility |
| --- | --- |
| Consumer plugin | Server item and block behavior, entity behavior, registration, recipes, and plugin-specific persistence. |
| Customies | Validate identifiers and factories, connect serializers and parsers, add creative entries, update guarded mappings, and adapt startup packets. |
| Axolotl-MP | Allocate runtime IDs, translate network and saved data, provide server gameplay behavior, and send startup packets. |
| Resource pack | Client textures, names, geometry, materials, render controllers, and other visual assets. |
| Bedrock client | Decide how supported packet fields and installed resource assets are displayed and used. |

Behavior-pack JSON is not a network API contract. A component documented for Add-Ons is not automatically accepted in Customies palette NBT. Send only fields supported by the packet path.

## Failure model

Registrations validate their identifiers, generated state mappings, serializers, deserializers, item data, and collisions before making changes to native registries. A failed factory or validation must not leave a partially registered identifier. Runtime IDs may be allocated before later validation fails, so rejected registration can consume an unused numeric ID for that server process. The identifier itself remains unregistered.

Native APIs are not transactional across every possible runtime failure. Treat an unexpected exception during the commit phase as a startup failure and restart after correcting the consumer. Do not catch it and continue loading a partially configured server.

## Concurrency and lifecycle

Registration is a main-thread startup operation. Do not call these APIs from asynchronous tasks. Workers must not retain mutable `Item` or `Block` instances as shared state. Custom block factories and state handlers are synchronized to each async worker before later tasks on that worker run. Create independent item instances through `ItemRegistry::get()`.

See the [public API reference](../reference/api.md) for exact contracts and [capabilities](../reference/capabilities.md) for supported features and constraints.
