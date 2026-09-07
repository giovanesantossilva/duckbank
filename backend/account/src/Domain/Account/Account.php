<?php

namespace App\Domain\Account;

use App\Domain\Entity;

final class Account extends Entity
{
    public function __construct(
        AccountId $id,
        private CustomerId $customerId,
        private AccountNumber $number,
        private AccountType $type,
        private AccountStatus $status,
        private Currency $currency,
        private \DateTimeImmutable $createdAt,
        private \DateTimeImmutable $updatedAt
    )
    {
        parent::__construct($id);
    }

    public static function create(
        string $customerId, string $accountNumber, string $accountType, string $currency
    ): self
    {
        $accountId = AccountId::create();
        $accountNumber = new AccountNumber($accountNumber);
        $customerId = new CustomerId($customerId);
        $accountType = AccountType::fromString($accountType);
        $accountStatus = AccountStatus::PENDING;
        $currency = new Currency($currency);
        $now = new \DateTimeImmutable();
        return new self($accountId, $customerId, $accountNumber, $accountType, $accountStatus, $currency, $now, $now);
    }

    public function activate(): void
    {
        if ($this->getStatus() !== AccountStatus::PENDING) {
            throw new \RuntimeException('Account not possible to activate');
        }
        $this->status = AccountStatus::ACTIVE;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function block(): void
    {
        if ($this->getStatus() !== AccountStatus::ACTIVE) {
            throw new \RuntimeException('Account not possible to block');
        }
        $this->status = AccountStatus::BLOCKED;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function unblock(): void
    {
        if ($this->getStatus() !== AccountStatus::BLOCKED) {
            throw new \RuntimeException('Account not possible to unblock');
        }
        $this->status = AccountStatus::ACTIVE;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getCustomerId(): CustomerId
    {
        return $this->customerId;
    }

    public function getNumber(): AccountNumber
    {
        return $this->number;
    }

    public function getType(): AccountType
    {
        return $this->type;
    }

    public function getStatus(): AccountStatus
    {
        return $this->status;
    }

    public function getCurrency(): Currency
    {
        return $this->currency;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }
}
