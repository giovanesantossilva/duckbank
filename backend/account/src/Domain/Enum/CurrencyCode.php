<?php

namespace App\Domain\Enum;

enum CurrencyCode: string
{
    case BRL = 'BRL';
    case USD = 'USD';

    /**
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }
}
