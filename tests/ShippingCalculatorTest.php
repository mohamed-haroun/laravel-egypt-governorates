<?php

declare(strict_types=1);

namespace MohamedHaroun\EgyptGovernorates\Tests;

use InvalidArgumentException;
use MohamedHaroun\EgyptGovernorates\Governorates;
use MohamedHaroun\EgyptGovernorates\Shipping\ShippingCalculator;
use PHPUnit\Framework\TestCase;

final class ShippingCalculatorTest extends TestCase
{
    private function calculator(array $overrides = []): ShippingCalculator
    {
        return new ShippingCalculator(array_merge([
            'free_over' => 1000,
            'cod_fee' => 15,
            'round' => 2,
            'zones' => [
                'greater-cairo' => [
                    'fee' => 40, 'included_kg' => 1, 'per_extra_kg' => 10,
                    'governorates' => ['cairo', 'giza'],
                ],
                'upper-egypt' => [
                    'fee' => 65, 'included_kg' => 1, 'per_extra_kg' => 15,
                    'governorates' => ['assiut'],
                ],
            ],
        ], $overrides));
    }

    public function test_a_flat_fee_per_governorate(): void
    {
        $this->assertSame(40.0, $this->calculator()->quote('cairo')->fee);
        $this->assertSame(40.0, $this->calculator()->quote('giza', 0.5)->fee);
        $this->assertSame(65.0, $this->calculator()->quote('assiut')->fee);
    }

    public function test_the_included_kilogram_is_free_and_every_started_kilogram_after_it_is_not(): void
    {
        $calc = $this->calculator();

        $this->assertSame(40.0, $calc->quote('cairo', 1.0)->fee, 'Exactly one kilo is included.');
        $this->assertSame(50.0, $calc->quote('cairo', 1.01)->fee, 'A started kilo bills whole.');
        $this->assertSame(50.0, $calc->quote('cairo', 2.0)->fee);
        $this->assertSame(60.0, $calc->quote('cairo', 3.0)->fee);
        $this->assertSame(80.0, $calc->quote('assiut', 2.0)->fee);

        $quote = $calc->quote('cairo', 3.0);
        $this->assertSame(40.0, $quote->baseFee);
        $this->assertSame(20.0, $quote->weightFee);
    }

    public function test_free_delivery_over_the_threshold(): void
    {
        $quote = $this->calculator()->quote('cairo', 3.0, 1000.0);

        $this->assertTrue($quote->free);
        $this->assertSame(0.0, $quote->fee);
        $this->assertSame(-60.0, $quote->breakdown()['free_shipping_discount']);

        $this->assertFalse($this->calculator()->quote('cairo', 1.0, 999.99)->free);
        $this->assertSame(40.0, $this->calculator()->quote('cairo', 1.0, 999.99)->fee);
    }

    public function test_free_delivery_is_off_when_the_threshold_is_null(): void
    {
        $calc = $this->calculator(['free_over' => null]);

        $this->assertFalse($calc->quote('cairo', 1.0, 100000.0)->free);
        $this->assertSame(40.0, $calc->quote('cairo', 1.0, 100000.0)->fee);
        $this->assertNull($calc->freeOver());
    }

    public function test_cash_on_delivery_fee_is_added_and_never_waived(): void
    {
        $calc = $this->calculator();

        $this->assertSame(55.0, $calc->quote('cairo', 1.0, 0.0, true)->fee);
        $this->assertSame(15.0, $calc->quote('cairo', 1.0, 5000.0, true)->fee, 'Free delivery does not waive the COD fee.');
        $this->assertSame(15.0, $calc->quote('cairo', 1.0, 0.0, true)->breakdown()['cash_on_delivery']);
    }

    public function test_an_unknown_governorate_is_refused(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Unknown governorate [atlantis]');

        $this->calculator()->quote('atlantis');
    }

    public function test_a_governorate_with_no_zone_is_refused_rather_than_guessed(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('No shipping zone is configured for governorate [luxor]');

        $this->calculator()->quote('luxor');
    }

    public function test_zone_lookup_and_listing(): void
    {
        $calc = $this->calculator();

        $this->assertSame('greater-cairo', $calc->zoneFor('giza'));
        $this->assertSame('upper-egypt', $calc->zoneFor('assiut'));
        $this->assertNull($calc->zoneFor('luxor'));
        $this->assertCount(2, $calc->zones());
        $this->assertSame(40.0, $calc->feeFor('cairo'));
        $this->assertSame(50.0, $calc->feeFor('cairo', 2.0));
    }

    public function test_the_shipped_config_prices_every_governorate_exactly_once(): void
    {
        $config = require __DIR__.'/../config/egypt-governorates.php';
        $calc = new ShippingCalculator($config['shipping']);

        $priced = [];

        foreach ($calc->zones() as $zone => $settings) {
            foreach ($settings['governorates'] as $governorate) {
                $this->assertTrue(Governorates::has($governorate), "Zone {$zone} names unknown governorate [{$governorate}].");
                $this->assertArrayNotHasKey($governorate, $priced, "[{$governorate}] is in two zones.");
                $priced[$governorate] = $zone;
                $this->assertGreaterThan(0, $calc->quote($governorate)->fee, "Zone {$zone} prices nothing.");
            }
        }

        foreach (Governorates::slugs() as $slug) {
            $this->assertArrayHasKey($slug, $priced, "The shipped config leaves {$slug} without a zone.");
        }
    }
}
