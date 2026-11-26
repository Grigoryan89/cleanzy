<?php
namespace App\Rules;

use App\Support\Phone;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ArmenianPhone implements ValidationRule {
  public function validate(string $attribute, mixed $value, Closure $fail): void {
    if (!Phone::valid((string) $value)) $fail('bad');
  }
}
