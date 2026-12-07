<?php

declare(strict_types=1);

namespace MohamedHaroun\EgyptGovernorates\Tests;

use MohamedHaroun\EgyptGovernorates\Cities;
use MohamedHaroun\EgyptGovernorates\Governorates;
use PHPUnit\Framework\TestCase;

final class CitiesTest extends TestCase
{
    public function test_every_governorate_has_cities(): void
    {
        foreach (Governorates::slugs() as $slug) {
            $this->assertGreaterThan(0, Cities::count($slug), "No cities for {$slug}.");
        }
    }

    public function test_the_data_has_no_orphans_or_empty_names(): void
    {
        foreach (Cities::all() as $governorate => $cities) {
            $this->assertTrue(Governorates::has($governorate), "Unknown governorate key [{$governorate}].");

            $slugs = [];

            foreach ($cities as $city) {
                $this->assertNotSame('', trim($city['ar']), "Empty Arabic name in {$governorate}.");
                $this->assertNotSame('', trim($city['en']), "Empty English name in {$governorate}.");
                $this->assertMatchesRegularExpression('/^[a-z0-9-]+$/', $city['slug'], "Bad slug [{$city['slug']}].");
                $this->assertArrayNotHasKey($city['slug'], $slugs, "Duplicate slug [{$city['slug']}] in {$governorate}.");
                $slugs[$city['slug']] = true;
            }
        }
    }

    public function test_arabic_names_are_actually_arabic(): void
    {
        foreach (Cities::all() as $governorate => $cities) {
            foreach ($cities as $city) {
                $this->assertMatchesRegularExpression('/\p{Arabic}/u', $city['ar'], "No Arabic letters in {$governorate}/{$city['slug']}.");
            }
        }
    }

    public function test_the_country_total_is_plausible(): void
    {
        $this->assertGreaterThan(300, Cities::count());
    }

    public function test_lookup_by_slug(): void
    {
        $this->assertTrue(Cities::has('cairo', 'al-azbakeyah'));
        $this->assertFalse(Cities::has('cairo', 'not-a-city'));
        $this->assertFalse(Cities::has('nowhere', 'al-azbakeyah'));
        $this->assertSame('الازبكية', Cities::name('cairo', 'al-azbakeyah'));
        $this->assertSame('Al Azbakeyah', Cities::name('cairo', 'al-azbakeyah', 'en'));
        $this->assertNull(Cities::name('cairo', 'not-a-city'));
    }

    public function test_options_for_a_select(): void
    {
        $options = Cities::options('cairo');

        $this->assertArrayHasKey('al-azbakeyah', $options);
        $this->assertSame('الازبكية', $options['al-azbakeyah']);
        $this->assertSame([], Cities::options('nowhere'));
    }

    public function test_find_accepts_the_spellings_people_type(): void
    {
        $this->assertSame('al-azbakeyah', Cities::find('cairo', 'الازبكية'));
        $this->assertSame('al-azbakeyah', Cities::find('cairo', 'ازبكيه'), 'Without the definite article.');
        $this->assertSame('al-azbakeyah', Cities::find('cairo', 'الأزبكية'));
        $this->assertSame('al-azbakeyah', Cities::find('cairo', 'al azbakeyah'));
        $this->assertSame('al-azbakeyah', Cities::find('cairo', 'al-azbakeyah'));
        $this->assertNull(Cities::find('cairo', 'قرية لا وجود لها'));
        $this->assertNull(Cities::find('cairo', null));
    }

    public function test_search_across_the_country_and_inside_one_governorate(): void
    {
        $national = Cities::search('ابو قير');
        $this->assertNotEmpty($national);
        $this->assertSame('alexandria', $national[0]['governorate']);

        $local = Cities::search('ازبك', 'cairo');
        $this->assertNotEmpty($local);
        $this->assertSame('cairo', $local[0]['governorate']);
        $this->assertSame([], Cities::search('ازبك', 'giza'));
        $this->assertSame([], Cities::search(''));
        $this->assertLessThanOrEqual(2, count(Cities::search('ا', null, 2)));
    }
}
