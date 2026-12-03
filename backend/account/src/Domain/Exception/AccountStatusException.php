<?php

namespace App\Domain\Exception;

final class AccountStatusException extends \InvalidArgumentException
{
    public function __construct(string $message = "Account is invalid")
    {
        parent::__construct($message);
    }
}
