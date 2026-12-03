<?php

namespace App\Domain\Exception;

final class AccountNumberException extends \InvalidArgumentException
{
    public function __construct(string $message = "Account number is invalid")
    {
        parent::__construct($message);
    }
}
