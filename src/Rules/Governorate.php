<?php

declare(strict_types=1);

namespace MohamedHaroun\EgyptGovernorates\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use MohamedHaroun\EgyptGovernorates\Governorates;

/**
 * Passes when the value is one of the 27 governorate slugs.
 *
 *     'governorate' => ['required', new Governorate()],
 *
 * Pass true to accept the Arabic or English name as well as the slug, which is
 * what you want for a form that posts the label of a <select>.
 *
 *     'governorate' => ['required', new Governorate(acceptNames: true)],
 */
final class Governorate implements ValidationRule
{
    public function __construct(private readonly bool $acceptNames = false)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('The :attribute must be a valid Egyptian governorate.');

            return;
        }

        if (Governorates::has($value)) {
            return;
        }

        if ($this->acceptNames && Governorates::find($value) !== null) {
            return;
        }

        $fail('The :attribute must be a valid Egyptian governorate.');
    }
}
