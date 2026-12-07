<?php

declare(strict_types=1);

namespace MohamedHaroun\EgyptGovernorates\Rules;

use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;
use MohamedHaroun\EgyptGovernorates\Cities;
use MohamedHaroun\EgyptGovernorates\Governorates;

/**
 * Passes when the city slug belongs to the governorate chosen in the same form.
 *
 *     'governorate' => ['required', new Governorate()],
 *     'city' => ['required', new City('governorate')],
 *
 * The governorate field name defaults to "governorate".
 */
final class City implements ValidationRule, DataAwareRule
{
    private array $data = [];

    public function __construct(private readonly string $governorateField = 'governorate')
    {
    }

    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $governorate = $this->data[$this->governorateField] ?? null;

        if (! is_string($governorate) || ! Governorates::has($governorate)) {
            $fail("The :attribute cannot be checked because {$this->governorateField} is not a valid governorate.");

            return;
        }

        if (! is_string($value) || ! Cities::has($governorate, $value)) {
            $fail('The selected :attribute does not belong to the chosen governorate.');
        }
    }
}
