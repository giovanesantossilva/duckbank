<?php

namespace App\Domain\Entity;

use App\Domain\Entity;
use App\Domain\Enum\EntryType;
use App\Domain\Identity;

final class Ledger extends Entity
{
    public function __construct(
        Identity $id,
        private Identity $accountId,
        private Identity $transactionId,
        private EntryType $type,
        private float $amount,
        private readonly \DateTimeImmutable $createdAt,
        private \DateTimeImmutable $updatedAt
    )
    {
        parent::__construct($id);
    }

    public static function credit(
        Identity $entryId, string $accountId, string $transactionId, float $amount
    ): self
    {
        $accountId = new Identity($accountId);
        $transactionId = new Identity($transactionId);
        $type = EntryType::CREDIT;
        $now = new \DateTimeImmutable();
        return new self($entryId, $accountId, $transactionId, $type, $amount, $now, $now);
    }

    public static function debit(
        Identity $entryId, string $accountId, string $transactionId, float $amount
    ): self
    {
        $accountId = new Identity($accountId);
        $transactionId = new Identity($transactionId);
        $type = EntryType::DEBIT;
        $now = new \DateTimeImmutable();
        return new self($entryId, $accountId, $transactionId, $type, $amount, $now, $now);
    }

    public function getAccountId(): Identity
    {
        return $this->accountId;
    }

    public function getTransactionId(): Identity
    {
        return $this->transactionId;
    }

    public function getType(): EntryType
    {
        return $this->type;
    }

    public function getAmount(): float
    {
        return $this->amount;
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
