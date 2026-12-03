<?php

namespace App\Application\Repository;

use App\Domain\Entity\Account;

interface AccountRepositoryInterface
{
    public function create(Account $account): void;
    public function findOneById(int $id): ?Account;
}
