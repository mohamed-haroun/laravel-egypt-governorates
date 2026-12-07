<?php

declare(strict_types=1);

namespace MohamedHaroun\EgyptGovernorates\Shipping;

use InvalidArgumentException;
use MohamedHaroun\EgyptGovernorates\Governorates;

/**
 * Delivery pricing the way Egyptian stores and couriers actually do it:
 * a flat fee per governorate, extra weight billed by the started kilogram,
 * and free delivery once the cart passes a threshold.
 *
 * Rates live in config/egypt-governorates.php. The values shipped there are
 * examples, not market prices: set your own.
 */
final class ShippingCalculator
{
    /**
     * @param array{
     *     zones?: array<string, array{fee?: int|float, included_kg?: int|float, per_extra_kg?: int|float, governorates?: list<string>}>,
     *     free_over?: int|float|null,
     *     cod_fee?: int|float,
     *     round?: int
     * } $config
     */
    public function __construct(private readonly array $config = [])
    {
    }

    /** The zone a governorate is priced in, or null when it is not configured. */
    public function zoneFor(string $governorate): ?string
    {
        foreach ((array) ($this->config['zones'] ?? []) as $zone => $settings) {
            if (in_array($governorate, (array) ($settings['governorates'] ?? []), true)) {
                return $zone;
            }
        }

        return null;
    }

    /** @return array<string, array{fee: int|float, included_kg: int|float, per_extra_kg: int|float, governorates: list<string>}> */
    public function zones(): array
    {
        return (array) ($this->config['zones'] ?? []);
    }

    /**
     * Price one delivery.
     *
     * @param  float  $weightKg  billable weight; a started kilogram counts whole
     * @param  float  $subtotal  cart subtotal, compared with the free-delivery threshold
     * @param  bool  $cashOnDelivery  adds the cash-on-delivery fee, which is never waived
     */
    public function quote(string $governorate, float $weightKg = 0.0, float $subtotal = 0.0, bool $cashOnDelivery = false): ShippingQuote
    {
        if (! Governorates::has($governorate)) {
            throw new InvalidArgumentException("Unknown governorate [{$governorate}].");
        }

        $zone = $this->zoneFor($governorate);

        if ($zone === null) {
            throw new InvalidArgumentException("No shipping zone is configured for governorate [{$governorate}].");
        }

        $settings = (array) $this->config['zones'][$zone];

        $base = (float) ($settings['fee'] ?? 0);
        $included = (float) ($settings['included_kg'] ?? 1);
        $perExtra = (float) ($settings['per_extra_kg'] ?? 0);

        $extraKg = max(0.0, $weightKg - $included);
        $weightFee = $extraKg > 0.0 ? ceil($extraKg) * $perExtra : 0.0;

        $free = $this->isFree($subtotal);
        $cod = $cashOnDelivery ? (float) ($this->config['cod_fee'] ?? 0) : 0.0;

        $fee = ($free ? 0.0 : $base + $weightFee) + $cod;

        return new ShippingQuote(
            governorate: $governorate,
            zone: $zone,
            fee: $this->round($fee),
            baseFee: $this->round($base),
            weightFee: $this->round($weightFee),
            codFee: $this->round($cod),
            free: $free,
            weightKg: $weightKg,
            subtotal: $subtotal,
        );
    }

    /** The delivery fee alone, for a quick "الشحن كام" lookup. */
    public function feeFor(string $governorate, float $weightKg = 0.0): float
    {
        return $this->quote($governorate, $weightKg)->fee;
    }

    public function freeOver(): ?float
    {
        $threshold = $this->config['free_over'] ?? null;

        return $threshold === null ? null : (float) $threshold;
    }

    private function isFree(float $subtotal): bool
    {
        $threshold = $this->freeOver();

        return $threshold !== null && $threshold > 0.0 && $subtotal >= $threshold;
    }

    private function round(float $value): float
    {
        return round($value, (int) ($this->config['round'] ?? 2));
    }
}
