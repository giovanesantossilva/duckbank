<?php

namespace App\Application\UseCase\Ledger\Debit;

final readonly class DebitLedgerOutput
{
    public function __construct(
        private string $id
    )
    {
    }

    public function getId(): string
    {
        return $this->id;
    }
}
