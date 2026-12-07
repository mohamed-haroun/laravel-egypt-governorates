# Changelog

## 2.0.0 - 2026-12-07

- 396 cities and districts, grouped by governorate, with Arabic and English names.
- New `Arabic` helper: folding for tashkeel, tatweel, the hamza forms of alef, ى and ئ, ة, ؤ, Arabic-Indic digits, and a leading "ال" (`key()`).
- `Governorates` entries gained `iso` (ISO 3166-2:EG) and `region`, plus `iso()`, `region()`, `regions()`, `byRegion()` and `find()`.
- New `Rules\City`, which checks a city belongs to the governorate chosen in the same form. `Rules\Governorate` can accept Arabic or English names with `acceptNames: true`.
- New `Shipping\ShippingCalculator`: a flat fee per zone, extra weight billed by the started kilogram, free delivery over a threshold, and an optional cash-on-delivery fee that is never waived.
- Config file, service provider and `data/SOURCES.md` provenance, with the city dataset's licence alongside the data.
- Laravel 13 support.

## 1.0.0

- The 27 governorates, a validation rule and select options.
