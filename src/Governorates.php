<?php

declare(strict_types=1);

namespace MohamedHaroun\EgyptGovernorates;

/**
 * The 27 governorates of Egypt, keyed by a stable lowercase slug.
 */
final class Governorates
{
    public const ALL = [
        'cairo' => ['en' => 'Cairo', 'ar' => 'القاهرة'],
        'giza' => ['en' => 'Giza', 'ar' => 'الجيزة'],
        'alexandria' => ['en' => 'Alexandria', 'ar' => 'الإسكندرية'],
        'qalyubia' => ['en' => 'Qalyubia', 'ar' => 'القليوبية'],
        'port-said' => ['en' => 'Port Said', 'ar' => 'بورسعيد'],
        'suez' => ['en' => 'Suez', 'ar' => 'السويس'],
        'dakahlia' => ['en' => 'Dakahlia', 'ar' => 'الدقهلية'],
        'sharqia' => ['en' => 'Sharqia', 'ar' => 'الشرقية'],
        'gharbia' => ['en' => 'Gharbia', 'ar' => 'الغربية'],
        'monufia' => ['en' => 'Monufia', 'ar' => 'المنوفية'],
        'beheira' => ['en' => 'Beheira', 'ar' => 'البحيرة'],
        'kafr-el-sheikh' => ['en' => 'Kafr El Sheikh', 'ar' => 'كفر الشيخ'],
        'damietta' => ['en' => 'Damietta', 'ar' => 'دمياط'],
        'ismailia' => ['en' => 'Ismailia', 'ar' => 'الإسماعيلية'],
        'fayoum' => ['en' => 'Fayoum', 'ar' => 'الفيوم'],
        'beni-suef' => ['en' => 'Beni Suef', 'ar' => 'بني سويف'],
        'minya' => ['en' => 'Minya', 'ar' => 'المنيا'],
        'assiut' => ['en' => 'Assiut', 'ar' => 'أسيوط'],
        'sohag' => ['en' => 'Sohag', 'ar' => 'سوهاج'],
        'qena' => ['en' => 'Qena', 'ar' => 'قنا'],
        'luxor' => ['en' => 'Luxor', 'ar' => 'الأقصر'],
        'aswan' => ['en' => 'Aswan', 'ar' => 'أسوان'],
        'red-sea' => ['en' => 'Red Sea', 'ar' => 'البحر الأحمر'],
        'new-valley' => ['en' => 'New Valley', 'ar' => 'الوادي الجديد'],
        'matrouh' => ['en' => 'Matrouh', 'ar' => 'مطروح'],
        'north-sinai' => ['en' => 'North Sinai', 'ar' => 'شمال سيناء'],
        'south-sinai' => ['en' => 'South Sinai', 'ar' => 'جنوب سيناء'],
    ];

    /** @return array<string, array{en: string, ar: string}> */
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
}
