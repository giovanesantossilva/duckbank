<?php

namespace App\Domain\Entity;

use App\Domain\Entity;
use App\Domain\Enum\AccountStatus;
use App\Domain\Enum\AccountType;
use App\Domain\Exception\AccountStatusException;
use App\Domain\Identity;
use App\Domain\ValueObject\AccountNumber;
use App\Domain\ValueObject\Currency;

final class Account extends Entity
{
    public function __construct(
        Identity $id,
        private readonly Identity $customerId,
        private readonly AccountNumber $number,
        private readonly AccountType $type,
        private AccountStatus $status,
        private readonly Currency $currency,
        private readonly \DateTimeImmutable $createdAt,
        private \DateTimeImmutable $updatedAt
    )
    {
        parent::__construct($id);
    }

    public static function create(
        Identity $accountId, string $customerId, string $accountNumber, string $accountType, string $currency
    ): self
    {
        $accountNumber = new AccountNumber($accountNumber);
        $customerId = new Identity($customerId);
        $accountType = AccountType::fromString($accountType);
        $accountStatus = AccountStatus::PENDING;
        $currency = new Currency($currency);
        $now = new \DateTimeImmutable();
        return new self($accountId, $customerId, $accountNumber, $accountType, $accountStatus, $currency, $now, $now);
    }

    public function activate(): void
    {
        if ($this->getStatus() !== AccountStatus::PENDING) {
            throw new AccountStatusException('Account not possible to activate');
        }
        $this->status = AccountStatus::ACTIVE;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function block(): void
    {
        if ($this->getStatus() !== AccountStatus::ACTIVE) {
            throw new AccountStatusException('Account not possible to block');
        }
        $this->status = AccountStatus::BLOCKED;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function unblock(): void
    {
        if ($this->getStatus() !== AccountStatus::BLOCKED) {
            throw new AccountStatusException('Account not possible to unblock');
        }
        $this->status = AccountStatus::ACTIVE;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getCustomerId(): Identity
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
