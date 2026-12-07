# Data sources

## Governorates

The 27 governorates, their Arabic and English names, the ISO 3166-2:EG codes and the region grouping.

- **ISO 3166-2:EG codes**: the "Current codes" table of the ISO 3166-2:EG entry, which reproduces the code list published by the ISO 3166 Maintenance Agency. Retrieved 7 December 2026 from https://en.wikipedia.org/wiki/ISO_3166-2:EG (raw wikitext: https://en.wikipedia.org/w/index.php?title=ISO_3166-2:EG&action=raw). The Arabic spellings in this package are the package's own (the common Egyptian spelling), not the ISO transliteration.
- **Region grouping**: the traditional Egyptian grouping (القاهرة الكبرى، الإسكندرية، الدلتا، مدن القناة، الصعيد، سيناء، المحافظات الحدودية). It is a grouping for shipping zones and filters, not an official administrative level.

## Cities and districts

396 cities and districts, with Arabic and English names.

- Source: https://github.com/Tech-Labs/egypt-governorates-and-cities-db, files `cities.json` and `governorates.json`.
- Licence: MIT, Copyright (c) 2016 Ibrahim Mohamed Abotaleb. The licence text is reproduced in `data/LICENSE-tech-labs.txt`.
- Retrieved: 7 December 2026.
- Transformations: their governorate ids were mapped to this package's slugs; city slugs were generated from the English name (lowercased, non-alphanumerics to hyphens, numbered when a name repeats inside one governorate); each governorate's list is sorted by Arabic name. Names are kept as the source has them, including its spelling choices (for example "الازبكية" without a hamza), which is why the package ships Arabic folding: `Arabic::normalize()` matches the spelling people type.

## What this package does not claim

The city list is a community dataset, not an official administrative register. Egypt's markaz and district boundaries change, and CAPMAS is the authority. If you need legally exact administrative units, use CAPMAS data. The governorate list and the ISO codes are stable; the city list is the part to check before you rely on it for anything official.
