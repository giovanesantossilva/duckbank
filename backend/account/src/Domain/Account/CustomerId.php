<?php

namespace App\Domain\Account;

use App\Domain\Identity;
use Symfony\Component\Uid\Uuid;

final class CustomerId extends Identity
{
    private string $value;

    public function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function create(): self
    {
        return new self(Uuid::v4()->toString());
    }

    public function getValue(): string
    {
        return $this->value;
    }
}
