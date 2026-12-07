<?php

declare(strict_types=1);

namespace MohamedHaroun\EgyptGovernorates;

/**
 * The 27 governorates of Egypt, keyed by a stable lowercase slug.
 *
 * `iso` is the ISO 3166-2:EG code, `region` is the traditional Egyptian grouping
 * used for shipping zones and filters. Data provenance: data/SOURCES.md.
 */
final class Governorates
{
    public const ALL = [
        'cairo' => ['en' => 'Cairo', 'ar' => 'القاهرة', 'iso' => 'EG-C', 'region' => 'greater-cairo'],
        'giza' => ['en' => 'Giza', 'ar' => 'الجيزة', 'iso' => 'EG-GZ', 'region' => 'greater-cairo'],
        'qalyubia' => ['en' => 'Qalyubia', 'ar' => 'القليوبية', 'iso' => 'EG-KB', 'region' => 'greater-cairo'],
        'alexandria' => ['en' => 'Alexandria', 'ar' => 'الإسكندرية', 'iso' => 'EG-ALX', 'region' => 'alexandria'],
        'dakahlia' => ['en' => 'Dakahlia', 'ar' => 'الدقهلية', 'iso' => 'EG-DK', 'region' => 'delta'],
        'sharqia' => ['en' => 'Sharqia', 'ar' => 'الشرقية', 'iso' => 'EG-SHR', 'region' => 'delta'],
        'gharbia' => ['en' => 'Gharbia', 'ar' => 'الغربية', 'iso' => 'EG-GH', 'region' => 'delta'],
        'monufia' => ['en' => 'Monufia', 'ar' => 'المنوفية', 'iso' => 'EG-MNF', 'region' => 'delta'],
        'beheira' => ['en' => 'Beheira', 'ar' => 'البحيرة', 'iso' => 'EG-BH', 'region' => 'delta'],
        'kafr-el-sheikh' => ['en' => 'Kafr El Sheikh', 'ar' => 'كفر الشيخ', 'iso' => 'EG-KFS', 'region' => 'delta'],
        'damietta' => ['en' => 'Damietta', 'ar' => 'دمياط', 'iso' => 'EG-DT', 'region' => 'delta'],
        'port-said' => ['en' => 'Port Said', 'ar' => 'بورسعيد', 'iso' => 'EG-PTS', 'region' => 'canal'],
        'suez' => ['en' => 'Suez', 'ar' => 'السويس', 'iso' => 'EG-SUZ', 'region' => 'canal'],
        'ismailia' => ['en' => 'Ismailia', 'ar' => 'الإسماعيلية', 'iso' => 'EG-IS', 'region' => 'canal'],
        'fayoum' => ['en' => 'Fayoum', 'ar' => 'الفيوم', 'iso' => 'EG-FYM', 'region' => 'upper-egypt'],
        'beni-suef' => ['en' => 'Beni Suef', 'ar' => 'بني سويف', 'iso' => 'EG-BNS', 'region' => 'upper-egypt'],
        'minya' => ['en' => 'Minya', 'ar' => 'المنيا', 'iso' => 'EG-MN', 'region' => 'upper-egypt'],
        'assiut' => ['en' => 'Assiut', 'ar' => 'أسيوط', 'iso' => 'EG-AST', 'region' => 'upper-egypt'],
        'sohag' => ['en' => 'Sohag', 'ar' => 'سوهاج', 'iso' => 'EG-SHG', 'region' => 'upper-egypt'],
        'qena' => ['en' => 'Qena', 'ar' => 'قنا', 'iso' => 'EG-KN', 'region' => 'upper-egypt'],
        'luxor' => ['en' => 'Luxor', 'ar' => 'الأقصر', 'iso' => 'EG-LX', 'region' => 'upper-egypt'],
        'aswan' => ['en' => 'Aswan', 'ar' => 'أسوان', 'iso' => 'EG-ASN', 'region' => 'upper-egypt'],
        'north-sinai' => ['en' => 'North Sinai', 'ar' => 'شمال سيناء', 'iso' => 'EG-SIN', 'region' => 'sinai'],
        'south-sinai' => ['en' => 'South Sinai', 'ar' => 'جنوب سيناء', 'iso' => 'EG-JS', 'region' => 'sinai'],
        'matrouh' => ['en' => 'Matrouh', 'ar' => 'مطروح', 'iso' => 'EG-MT', 'region' => 'frontier'],
        'red-sea' => ['en' => 'Red Sea', 'ar' => 'البحر الأحمر', 'iso' => 'EG-BA', 'region' => 'frontier'],
        'new-valley' => ['en' => 'New Valley', 'ar' => 'الوادي الجديد', 'iso' => 'EG-WAD', 'region' => 'frontier'],
    ];


    /** @return array<string, array{en: string, ar: string, iso: string, region: string}> */
    public static function all(): array
    {
        return self::ALL;
    }

    /** @return list<string> */
    public static function slugs(): array
    {
        return array_keys(self::ALL);
    }

    public static function has(string $slug): bool
    {
        return isset(self::ALL[$slug]);
    }

    /** Name in "ar" or "en". Returns null for an unknown slug. */
    public static function name(string $slug, string $locale = 'ar'): ?string
    {
        return self::ALL[$slug][$locale === 'ar' ? 'ar' : 'en'] ?? null;
    }

    /** The ISO 3166-2:EG code, for example "EG-C" for Cairo. */
    public static function iso(string $slug): ?string
    {
        return self::ALL[$slug]['iso'] ?? null;
    }

    /** The region slug, for example "greater-cairo", "delta" or "upper-egypt". */
    public static function region(string $slug): ?string
    {
        return self::ALL[$slug]['region'] ?? null;
    }

    /** @return list<string> */
    public static function regions(): array
    {
        return array_values(array_unique(array_column(self::ALL, 'region')));
    }

    /** @return array<string, string> slug => name, for one region */
    public static function byRegion(string $region, string $locale = 'ar'): array
    {
        $key = $locale === 'ar' ? 'ar' : 'en';
        $out = [];

        foreach (self::ALL as $slug => $governorate) {
            if ($governorate['region'] === $region) {
                $out[$slug] = $governorate[$key];
            }
        }

        return $out;
    }

    /**
     * Options for a <select>: slug => name in the given locale.
     *
     * @return array<string, string>
     */
    public static function options(string $locale = 'ar'): array
    {
        $key = $locale === 'ar' ? 'ar' : 'en';

        return array_map(fn (array $g) => $g[$key], self::ALL);
    }

    /**
     * Find a slug from a name the way a person types it: Arabic or English,
     * with or without hamza, tashkeel or ta marbuta, and ignoring case.
     */
    public static function find(?string $name): ?string
    {
        if ($name === null || trim($name) === '') {
            return null;
        }

        if (self::has($name)) {
            return $name;
        }

        $needle = Arabic::key($name);

        foreach (self::ALL as $slug => $governorate) {
            if (Arabic::key($governorate['ar']) === $needle || Arabic::key($governorate['en']) === $needle) {
                return $slug;
            }
        }

        return null;
    }
}
