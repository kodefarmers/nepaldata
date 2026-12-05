# Data sources and limitations

NepalData v2 uses the five PHP data files under [`src/Datas`](src/Datas) from the v1 repository. They are shipped byte-for-byte as found in the source checkout for this rewrite. The original repository does not cite an authoritative dataset publication, date, or license separate from the project license. The package reflects this snapshot; it does not claim to represent the current official administrative registry.

The typed API reads `allData.php`, which groups the bundled local levels by province, district, and classification in both languages. Using that hierarchy avoids joining separate views on names that differ across files. The other four files remain available through `raw()`. Tests fingerprint the five views in both languages and reconstruct each hierarchy through the typed relationships.

| Typed view, per language | Records |
| --- | ---: |
| Provinces | 7 |
| Districts | 77 |
| Metropolitan cities | 6 |
| Sub-metropolitan cities | 9 |
| Municipalities | 259 |
| Rural municipalities | 447 |
| Total local levels | 721 |

## Observed differences for review

- The English flat province list and province-to-district map say `Madesh`. The nested hierarchy says `Madhesh`.
- The English flat district list and province-to-district map say `Kavrepalanchowk` and `Tehrathum`. The nested hierarchy and district-to-local-level map say `Kavrepalanchok` and `Terhathum`.
- The Nepali flat district list has 79 entries; the hierarchy and province-to-district map each have 77. The flat-only names are `वैतडी`, `कन्चनपुर`, `काभ्रेपालाञ्चोक`, `नवलपरासी ( बर्दघाट सुस्ता पूर्व )`, `नवलपरासी ( बर्दघाट सुस्ता पश्चिम )`, `रुकुम`, `रुकुम ( पूर्वी भाग )`, `रुकुम ( पश्चिम भाग)`, and `संखुवासभा`. Names found only in the nested view are `बैतडी`, `कञ्चनपुर`, `काभ्रेपलान्चोक`, `नवलपुर`, `पूर्वी रुकुम`, `पश्चिम रुकुम`, and `सङ्खुवासभा`.
- The flat district-to-local-level map matches the nested hierarchy when flattened by district, in both languages. Some districts have sparse coverage: for example, `Dhanusa` has one local level in the snapshot.
- Names are not unique across districts (for example, `Madi` appears in four English district entries). Each occurrence is kept with its source classification and relationships.
- The source has no official codes, coordinates, ward dataset, or explicit cross-language record identifiers. The flat English and Nepali district lists also differ in order and size. For provinces and districts, the package maps stable named IDs to the exact names recorded in both hierarchies. For local levels, IDs are assigned from source order within a language and are only valid for that snapshot; the package does not infer translations for local levels.

Please open a separate issue for a data correction and include a citation and publication date. This release does not resolve the differences above.
