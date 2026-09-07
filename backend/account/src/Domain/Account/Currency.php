<?php

namespace App\Domain\Account;

final class Currency
{
    private string $value;

    public function __construct(
        string $currency
    ) {
        $value = CurrencyCode::tryFrom(strtoupper($currency));
        if (!in_array($value, [CurrencyCode::BRL, CurrencyCode::USD], true)) {
            throw new CurrencyException();
        }
        $this->value = $value->getValue();
    }

    public function getValue(): string
    {
        return $this->value;
    }
}
