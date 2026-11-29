# CustomGeometry_RP asset attribution

This pack includes Microsoft sample assets under the MIT License. The license text is included in `LICENSES/MIT.txt`.

- Source: [microsoft/minecraft-samples](https://github.com/microsoft/minecraft-samples).
- Source revision: [5e04b6f719c316b0611f569af0cab7d6e9a2fb26](https://github.com/microsoft/minecraft-samples/tree/5e04b6f719c316b0611f569af0cab7d6e9a2fb26).
- Copyright: Microsoft Corporation.
- License: MIT.
- Example: [CustomGeometry](../../plugins/CustomGeometry/README.md).
- Source paths, destination paths, and modifications:
  - custom_items/resource_packs/custom_item/textures/items/wrench_ico.png → textures/items/wrench.png, copied unchanged.
  - custom_items/resource_packs/custom_item/textures/items/wrench.png → textures/items/wrench_model.png, copied unchanged.
  - custom_items/resource_packs/custom_item/models/entity/wrench.geo.json → models/entity/wrench.geo.json, UV dimensions updated from 32×32 to the 64×64 source texture dimensions.
  - custom_items/resource_packs/custom_item/attachables/wrench.player.json → attachables/model_wrench.player.json, identifier and model texture adapted and hold animations removed because they target an absent player bone.
- Texture atlas and localization files were authored for this example.
- No Microsoft marks or branding are included. Microsoft does not endorse this project.
