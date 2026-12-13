<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final class SkuIndustrialRule implements ValidationRule
{
    // Valida o padrão de SKU dos produtos industriais.
    public function validate(
        string $attribute,
        mixed $value,
        Closure $fail
    ): void {
        if (!is_string($value) || preg_match('/^PRD-\d{4}$/', $value) !== 1) {
            $fail('O campo :attribute deve seguir o padrão PRD-0000 (ex.: PRD-1042).');
        }
    }
}