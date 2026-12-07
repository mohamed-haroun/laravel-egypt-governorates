<?php

declare(strict_types=1);

namespace MohamedHaroun\EgyptGovernorates;

/**
 * Arabic text the way people actually type it.
 *
 * Two spellings that look the same to a reader ("الإسكندرية" and "الاسكندريه")
 * normalize to the same string, so a search box can match both.
 */
final class Arabic
{
    private const DIACRITICS = '/[\x{0610}-\x{061A}\x{064B}-\x{065F}\x{0670}\x{06D6}-\x{06ED}\x{0640}]/u';

    private const LETTERS = [
        'أ' => 'ا', 'إ' => 'ا', 'آ' => 'ا', 'ٱ' => 'ا', 'ٲ' => 'ا', 'ٳ' => 'ا',
        'ى' => 'ي', 'ئ' => 'ي', 'ي' => 'ي',
        'ؤ' => 'و',
        'ة' => 'ه',
        'ء' => '',
    ];

    private const DIGITS = [
        '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
        '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
        '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
    ];

    /**
     * Fold a name to a comparable form: no tashkeel or tatweel, one spelling per
     * letter (ا ي و ه), Arabic-Indic digits to ASCII, lower case, single spaces.
     */
    public static function normalize(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        $value = strtr($value, self::DIGITS);
        $value = (string) preg_replace(self::DIACRITICS, '', $value);
        $value = strtr($value, self::LETTERS);
        $value = mb_strtolower($value, 'UTF-8');
        $value = (string) preg_replace('/[^\p{L}\p{N} ]+/u', ' ', $value);
        $value = (string) preg_replace('/\s+/u', ' ', $value);

        return trim($value);
    }

    /**
     * The comparison key for a name: normalize(), then drop a leading "ال" so
     * "اسكندريه" matches "الإسكندرية". Two letters must remain after it, which
     * keeps a short word like "ال" itself intact.
     */
    public static function key(?string $value): string
    {
        $normalized = self::normalize($value);

        if (str_starts_with($normalized, 'ال') && mb_strlen($normalized, 'UTF-8') > 4) {
            return mb_substr($normalized, 2, null, 'UTF-8');
        }

        return $normalized;
    }

    /** True when two names are the same after folding. */
    public static function equals(?string $a, ?string $b): bool
    {
        return self::normalize($a) === self::normalize($b);
    }

    /** True when $haystack contains $needle after folding both. */
    public static function contains(?string $haystack, ?string $needle): bool
    {
        $needle = self::normalize($needle);

        if ($needle === '') {
            return false;
        }

        return str_contains(self::normalize($haystack), $needle);
    }
}
