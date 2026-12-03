<?php

namespace App\Domain\Exception;

final class CurrencyException extends \InvalidArgumentException
{
    public function __construct(string $message = "Currency is invalid")
    {
        parent::__construct($message);
    }
}
