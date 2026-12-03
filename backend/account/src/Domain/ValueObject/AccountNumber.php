<?php

namespace App\Domain\ValueObject;

use App\Domain\Exception\AccountNumberException;

final class AccountNumber
{
    private string $value;

    public function __construct(string $value)
    {
        if (!preg_match('/^\d{6}-\d$/', $value)) {
            throw new AccountNumberException();
        }
        $this->value = $value;
    }

    public function getValue(): string
    {
        return $this->value;
    }
}
