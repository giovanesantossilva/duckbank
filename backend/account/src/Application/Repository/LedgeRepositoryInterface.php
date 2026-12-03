<?php

namespace App\Application\Repository;

use App\Domain\Entity\Ledger;

interface LedgeRepositoryInterface
{
    public function create(Ledger $ledgerEntry): void;
}
