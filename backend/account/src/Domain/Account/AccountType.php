<?php

namespace App\Domain\Account;

enum AccountType: string
{
    case CHECKING = 'CHECKING';
    case SAVINGS = 'SAVINGS';

    /**
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }

    public static function fromString(string $value): self
    {
        return self::tryFrom($value) ?? throw new AccountTypeException();
    }
}
