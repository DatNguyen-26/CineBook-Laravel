<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

// Mật khẩu phải có ít nhất 1 chữ cái và 1 chữ số
class LettersAndNumbers implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $value = (string) $value;

        if (! preg_match('/\p{L}/u', $value) || ! preg_match('/\d/', $value)) {
            $fail('Mật khẩu phải bao gồm cả chữ và số.');
        }
    }
}
