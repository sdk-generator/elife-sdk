# Source of the contract

- **What:** eLife's API description, RAML 1.0 with draft-04 JSON schemas: `dist/api.raml`, `dist/model/` and `dist/samples/` of <https://github.com/elifesciences/api-raml>, commit `22256ee0732b9a04b6a508d8b6747fa5e2225b79` (2026-12-14). MIT license, see `LICENSE` in this folder.
- **Correction:** in `model/promotional-collection.v1.json` and `model/promotional-collection.v2.json`, the items of `summary` are a paragraph **or a list block** (`{"type": "list", "prefix", "items"}`). The published description allows only paragraphs, but the live API answers some promotional collections with lists in their summary (December 2026).
- Nothing else is changed.
