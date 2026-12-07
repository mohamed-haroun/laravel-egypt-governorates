<?php

declare(strict_types=1);

namespace MohamedHaroun\EgyptGovernorates;

/**
 * Cities and districts of Egypt, grouped by governorate slug.
 *
 * Data provenance and licence: data/SOURCES.md.
 */
final class Cities
{
    /** @var array<string, list<array{slug: string, ar: string, en: string}>>|null */
    private static ?array $all = null;

    /** @return array<string, list<array{slug: string, ar: string, en: string}>> */
    public static function all(): array
    {
        return self::$all ??= require __DIR__.'/../data/cities.php';
    }

    /** @return list<array{slug: string, ar: string, en: string}> */
    public static function forGovernorate(string $governorate): array
    {
        return self::all()[$governorate] ?? [];
    }

    public static function has(string $governorate, string $city): bool
    {
        foreach (self::forGovernorate($governorate) as $entry) {
            if ($entry['slug'] === $city) {
                return true;
            }
        }

        return false;
    }

    /** City name in "ar" or "en". Null when the pair is unknown. */
    public static function name(string $governorate, string $city, string $locale = 'ar'): ?string
    {
        foreach (self::forGovernorate($governorate) as $entry) {
            if ($entry['slug'] === $city) {
                return $entry[$locale === 'ar' ? 'ar' : 'en'];
            }
        }

        return null;
    }

    /** @return array<string, string> city slug => name, for a <select> */
    public static function options(string $governorate, string $locale = 'ar'): array
    {
        $key = $locale === 'ar' ? 'ar' : 'en';
        $out = [];

        foreach (self::forGovernorate($governorate) as $entry) {
            $out[$entry['slug']] = $entry[$key];
        }

        return $out;
    }

    /**
     * Resolve a city slug from a name as a person types it, Arabic or English,
     * with or without hamza, tashkeel or ta marbuta.
     */
    public static function find(string $governorate, ?string $name): ?string
    {
        if ($name === null || trim($name) === '') {
            return null;
        }

        if (self::has($governorate, $name)) {
            return $name;
        }

        $needle = Arabic::key($name);

        foreach (self::forGovernorate($governorate) as $entry) {
            if (Arabic::key($entry['ar']) === $needle || Arabic::key($entry['en']) === $needle) {
                return $entry['slug'];
            }
        }

        return null;
    }

    /**
     * Substring search over one governorate, or over the whole country.
     *
     * @return list<array{governorate: string, slug: string, ar: string, en: string}>
     */
    public static function search(string $term, ?string $governorate = null, int $limit = 20): array
    {
        $needle = Arabic::normalize($term);

        if ($needle === '') {
            return [];
        }

        $scope = $governorate === null
            ? self::all()
            : array_filter(self::all(), fn (string $slug) => $slug === $governorate, ARRAY_FILTER_USE_KEY);

        $out = [];

        foreach ($scope as $slug => $cities) {
            foreach ($cities as $entry) {
                if (str_contains(Arabic::normalize($entry['ar']), $needle) || str_contains(Arabic::normalize($entry['en']), $needle)) {
                    $out[] = ['governorate' => $slug] + $entry;

                    if (count($out) >= $limit) {
                        return $out;
                    }
                }
            }
        }

        return $out;
    }

    public static function count(?string $governorate = null): int
    {
        return $governorate === null
            ? array_sum(array_map('count', self::all()))
            : count(self::forGovernorate($governorate));
    }
}
