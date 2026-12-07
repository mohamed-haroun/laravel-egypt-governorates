<?php

declare(strict_types=1);

namespace MohamedHaroun\EgyptGovernorates\Shipping;

/** One delivery price for one governorate, with the parts that built it. */
final class ShippingQuote
{
    public function __construct(
        public readonly string $governorate,
        public readonly ?string $zone,
        public readonly float $fee,
        public readonly float $baseFee,
        public readonly float $weightFee,
        public readonly float $codFee,
        public readonly bool $free,
        public readonly float $weightKg,
        public readonly float $subtotal,
    ) {
    }

    /** The parts of the price, for an order summary or a debug line. */
    public function breakdown(): array
    {
        return [
            'base' => $this->baseFee,
            'weight' => $this->weightFee,
            'cash_on_delivery' => $this->codFee,
            'free_shipping_discount' => $this->free ? -1 * ($this->baseFee + $this->weightFee) : 0.0,
            'total' => $this->fee,
        ];
    }
}
