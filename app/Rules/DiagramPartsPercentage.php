<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class DiagramPartsPercentage implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $totalPercent = 0;
        $activeCount = 0;

        if (! is_array($value)) {
            return;
        }

        foreach ($value as $part) {
            if (isset($part['active']) && $part['active'] && isset($part['percent'])) {
                $totalPercent += (int) $part['percent'];
                $activeCount++;
            }
        }

        if ($activeCount > 0 && $totalPercent !== 100) {
            $fail(__('forms.messages.diagram_parts_percentage_error', ['percent' => $totalPercent]));
        }
    }
}
