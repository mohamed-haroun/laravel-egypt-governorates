<?php

declare(strict_types=1);

namespace MohamedHaroun\EgyptGovernorates\Tests;

use MohamedHaroun\EgyptGovernorates\Governorates;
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
}
