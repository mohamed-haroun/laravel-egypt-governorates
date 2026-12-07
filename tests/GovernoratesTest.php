<?php

declare(strict_types=1);

namespace MohamedHaroun\EgyptGovernorates\Tests;

use MohamedHaroun\EgyptGovernorates\Governorates;
use MohamedHaroun\EgyptGovernorates\Rules\City;
use MohamedHaroun\EgyptGovernorates\Rules\Governorate;
use PHPUnit\Framework\TestCase;

final class GovernoratesTest extends TestCase
{
    public function test_there_are_27_governorates(): void
    {
        $this->assertCount(27, Governorates::all());
        $this->assertCount(27, array_unique(Governorates::slugs()));
    }

    public function test_every_entry_has_both_names(): void
    {
        foreach (Governorates::all() as $slug => $names) {
            $this->assertNotSame('', $names['en'], $slug);
            $this->assertNotSame('', $names['ar'], $slug);
        }
    }

    public function test_every_governorate_has_a_unique_iso_code_and_a_region(): void
    {
        $codes = [];
        $regions = Governorates::regions();

        foreach (Governorates::all() as $slug => $governorate) {
            $this->assertMatchesRegularExpression('/^EG-[A-Z]{1,3}$/', $governorate['iso'], $slug);
            $this->assertArrayNotHasKey($governorate['iso'], $codes, "Duplicate ISO code on {$slug}.");
            $codes[$governorate['iso']] = $slug;
            $this->assertContains($governorate['region'], $regions, $slug);
        }

        $this->assertCount(27, $codes);
        $this->assertSame('EG-C', Governorates::iso('cairo'));
        $this->assertSame('EG-AST', Governorates::iso('assiut'));
        $this->assertNull(Governorates::iso('atlantis'));
    }

    public function test_regions_group_the_country(): void
    {
        $counted = 0;

        foreach (Governorates::regions() as $region) {
            $counted += count(Governorates::byRegion($region));
        }

        $this->assertSame(27, $counted);
        $this->assertSame(['cairo', 'giza', 'qalyubia'], array_keys(Governorates::byRegion('greater-cairo')));
        $this->assertSame('greater-cairo', Governorates::region('giza'));
        $this->assertSame([], Governorates::byRegion('atlantis'));
    }

    public function test_name_lookup(): void
    {
        $this->assertSame('القاهرة', Governorates::name('cairo'));
        $this->assertSame('Cairo', Governorates::name('cairo', 'en'));
        $this->assertNull(Governorates::name('atlantis'));
    }

    public function test_options(): void
    {
        $this->assertSame('الجيزة', Governorates::options()['giza']);
        $this->assertSame('Giza', Governorates::options('en')['giza']);
        $this->assertCount(27, Governorates::options());
    }

    public function test_find_accepts_the_spellings_people_type(): void
    {
        $this->assertSame('cairo', Governorates::find('cairo'));
        $this->assertSame('alexandria', Governorates::find('الإسكندرية'));
        $this->assertSame('alexandria', Governorates::find('الاسكندريه'));
        $this->assertSame('alexandria', Governorates::find('Alexandria'));
        $this->assertSame('assiut', Governorates::find('اسيوط'));
        $this->assertSame('kafr-el-sheikh', Governorates::find('كفر الشيخ'));
        $this->assertNull(Governorates::find('atlantis'));
        $this->assertNull(Governorates::find(''));
        $this->assertNull(Governorates::find(null));
    }

    public function test_rule(): void
    {
        $rule = new Governorate();
        $failed = false;
        $rule->validate('governorate', 'luxor', function () use (&$failed) { $failed = true; });
        $this->assertFalse($failed);

        $rule->validate('governorate', 'atlantis', function () use (&$failed) { $failed = true; });
        $this->assertTrue($failed);
    }

    public function test_rule_rejects_arabic_names_unless_asked(): void
    {
        $strict = new Governorate();
        $failed = false;
        $strict->validate('governorate', 'القاهرة', function () use (&$failed) { $failed = true; });
        $this->assertTrue($failed, 'The default rule only accepts slugs.');

        $lenient = new Governorate(acceptNames: true);
        $failed = false;
        $lenient->validate('governorate', 'القاهرة', function () use (&$failed) { $failed = true; });
        $this->assertFalse($failed);

        $failed = false;
        $lenient->validate('governorate', 'اسكندريه', function () use (&$failed) { $failed = true; });
        $this->assertFalse($failed);

        $failed = false;
        $lenient->validate('governorate', 'atlantis', function () use (&$failed) { $failed = true; });
        $this->assertTrue($failed);
    }

    public function test_city_rule_checks_the_governorate_from_the_same_form(): void
    {
        $rule = (new City('governorate'))->setData(['governorate' => 'cairo']);
        $failed = false;
        $rule->validate('city', 'al-azbakeyah', function () use (&$failed) { $failed = true; });
        $this->assertFalse($failed);

        $failed = false;
        $rule->validate('city', 'sidi-gaber', function () use (&$failed) { $failed = true; });
        $this->assertTrue($failed, 'A city from another governorate must fail.');

        $failed = false;
        (new City())->setData(['governorate' => 'nowhere'])->validate('city', 'al-azbakeyah', function () use (&$failed) { $failed = true; });
        $this->assertTrue($failed, 'An invalid governorate must fail.');
    }
}
