<?php

namespace App\Domain\ValueObject;

use App\Domain\Enum\CurrencyCode;
use App\Domain\Exception\CurrencyException;

final class Currency
{
    private string $value;

    public function __construct(
        string $currency
    ) {
        $value = CurrencyCode::tryFrom(strtoupper($currency));
        if (!$value) {
            throw new CurrencyException();
        }
        $this->value = $value->getValue();
    }

    public function getValue(): string
    {
        return $this->value;
    }
}
