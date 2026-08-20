<?php

namespace App\Rules;

use BlockchainSdk\Laravel\Facades\Blockchain;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidCryptoAddress implements ValidationRule
{
    public function __construct(
        protected string $network
    ) {}

    /**
     * Run the validation rule using Blockchain SDK.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value) || !Blockchain::validateAddress($this->network, $value)) {
            $networkName = strtoupper($this->network);
            $fail("The :attribute is not a valid {$networkName} destination wallet address.");
        }
    }
}
