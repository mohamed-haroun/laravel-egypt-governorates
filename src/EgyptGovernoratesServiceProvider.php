<?php

declare(strict_types=1);

namespace MohamedHaroun\EgyptGovernorates;

use Illuminate\Support\ServiceProvider;
use MohamedHaroun\EgyptGovernorates\Shipping\ShippingCalculator;

final class EgyptGovernoratesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/egypt-governorates.php', 'egypt-governorates');

        $this->app->singleton(ShippingCalculator::class, fn ($app) => new ShippingCalculator(
            (array) $app['config']->get('egypt-governorates.shipping', []),
        ));
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/egypt-governorates.php' => config_path('egypt-governorates.php'),
        ], 'egypt-governorates-config');
    }
}
