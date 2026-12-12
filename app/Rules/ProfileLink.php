<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ProfileLink implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value) || !preg_match('~^(?:https?://|/(?!/)|#)~i', $value)) {
            $fail('Gunakan tautan http://, https://, jalur /, atau bagian halaman #.');
        }
    }
}
