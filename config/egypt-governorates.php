<?php

return [
    /*
     * Delivery pricing.
     *
     * Every zone is a flat fee for the first `included_kg`, plus `per_extra_kg`
     * for each started kilogram above it. A governorate belongs to exactly one
     * zone. `free_over` waives the delivery fee once the cart subtotal reaches
     * it; the cash-on-delivery fee is never waived.
     *
     * The numbers below are examples to start from, not market rates.
     * Set your own from what your courier charges you.
     */
    'shipping' => [
        'free_over' => null,
        'cod_fee' => 0,
        'round' => 2,

        'zones' => [
            'greater-cairo' => [
                'fee' => 40,
                'included_kg' => 1,
                'per_extra_kg' => 10,
                'governorates' => ['cairo', 'giza', 'qalyubia'],
            ],
            'alexandria' => [
                'fee' => 50,
                'included_kg' => 1,
                'per_extra_kg' => 12,
                'governorates' => ['alexandria'],
            ],
            'delta' => [
                'fee' => 55,
                'included_kg' => 1,
                'per_extra_kg' => 12,
                'governorates' => [
                    'dakahlia', 'sharqia', 'gharbia', 'monufia', 'beheira', 'kafr-el-sheikh', 'damietta',
                ],
            ],
            'canal' => [
                'fee' => 60,
                'included_kg' => 1,
                'per_extra_kg' => 15,
                'governorates' => ['port-said', 'suez', 'ismailia'],
            ],
            'upper-egypt' => [
                'fee' => 65,
                'included_kg' => 1,
                'per_extra_kg' => 15,
                'governorates' => [
                    'fayoum', 'beni-suef', 'minya', 'assiut', 'sohag', 'qena', 'luxor', 'aswan',
                ],
            ],
            'sinai' => [
                'fee' => 90,
                'included_kg' => 1,
                'per_extra_kg' => 20,
                'governorates' => ['north-sinai', 'south-sinai'],
            ],
            'frontier' => [
                'fee' => 100,
                'included_kg' => 1,
                'per_extra_kg' => 25,
                'governorates' => ['matrouh', 'red-sea', 'new-valley'],
            ],
        ],
    ],
];
