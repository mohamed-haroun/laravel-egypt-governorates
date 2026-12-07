<?php

declare(strict_types=1);

namespace MohamedHaroun\EgyptGovernorates\Tests;

use Illuminate\Support\Facades\Validator;
use MohamedHaroun\EgyptGovernorates\EgyptGovernoratesServiceProvider;
use MohamedHaroun\EgyptGovernorates\Rules\City;
use MohamedHaroun\EgyptGovernorates\Rules\Governorate;
use MohamedHaroun\EgyptGovernorates\Shipping\ShippingCalculator;
use Orchestra\Testbench\TestCase;

final class LaravelIntegrationTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [EgyptGovernoratesServiceProvider::class];
    }

    public function test_the_config_file_and_the_calculator_are_registered(): void
    {
        $this->assertIsArray(config('egypt-governorates.shipping.zones'));
        $this->assertArrayHasKey('greater-cairo', config('egypt-governorates.shipping.zones'));

        $calculator = $this->app->make(ShippingCalculator::class);

        $this->assertInstanceOf(ShippingCalculator::class, $calculator);
        $this->assertSame('greater-cairo', $calculator->zoneFor('cairo'));
        $this->assertGreaterThan(0, $calculator->quote('cairo')->fee);
    }

    public function test_a_checkout_form_validates_governorate_and_city_together(): void
    {
        $rules = [
            'governorate' => ['required', new Governorate()],
            'city' => ['required', new City('governorate')],
        ];

        $valid = Validator::make(['governorate' => 'cairo', 'city' => 'al-azbakeyah'], $rules);
        $this->assertTrue($valid->passes(), (string) $valid->errors());

        $mismatch = Validator::make(['governorate' => 'giza', 'city' => 'al-azbakeyah'], $rules);
        $this->assertTrue($mismatch->fails());
        $this->assertArrayHasKey('city', $mismatch->errors()->toArray());

        $badGovernorate = Validator::make(['governorate' => 'atlantis', 'city' => 'al-azbakeyah'], $rules);
        $this->assertTrue($badGovernorate->fails());
        $this->assertArrayHasKey('governorate', $badGovernorate->errors()->toArray());
    }

    public function test_a_form_that_posts_the_arabic_label_can_pass(): void
    {
        $validator = Validator::make(
            ['governorate' => 'الإسكندرية'],
            ['governorate' => ['required', new Governorate(acceptNames: true)]],
        );

        $this->assertTrue($validator->passes(), (string) $validator->errors());
    }
}
