<?php

namespace App\Domain\Exception;

final class AccountTypeException extends \InvalidArgumentException
{
    public function __construct(string $message = "Account type is invalid")
    {
        parent::__construct($message);
    }
}
