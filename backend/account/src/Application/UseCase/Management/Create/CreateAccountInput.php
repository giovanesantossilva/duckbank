<?php

namespace App\Application\UseCase\Management\Create;

final readonly class CreateAccountInput
{
    public function __construct(
        private string $customerId,
        private string $accountNumber,
        private string $accountType,
        private string $currency
    )
    {
    }

    public function getCustomerId(): string
    {
        return $this->customerId;
    }

    public function getAccountNumber(): string
    {
        return $this->accountNumber;
    }

    public function getAccountType(): string
    {
        return $this->accountType;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }
}
