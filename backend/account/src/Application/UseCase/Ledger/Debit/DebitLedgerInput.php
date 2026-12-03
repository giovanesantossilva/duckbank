<?php

namespace App\Application\UseCase\Ledger\Debit;

final readonly class DebitLedgerInput
{
    public function __construct(
        private string $accountId,
        private string $transactionId,
        private float $amount
    )
    {
    }

    public function getAccountId(): string
    {
        return $this->accountId;
    }

    public function getTransactionId(): string
    {
        return $this->transactionId;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }
}
