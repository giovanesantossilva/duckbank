<?php

namespace App\Application\UseCase\Ledger\Debit;

use App\Application\Identity\IdentityGeneratorInterface;
use App\Application\Repository\AccountRepositoryInterface;
use App\Application\Repository\LedgeRepositoryInterface;
use App\Domain\Entity\Ledger;

final readonly class DebitLedgerUseCase
{
    public function __construct(
        private IdentityGeneratorInterface $identityGenerator,
        private AccountRepositoryInterface $accountRepository,
        private LedgeRepositoryInterface $ledgerRepository,
    )
    {
    }

    public function execute(DebitLedgerInput $input): DebitLedgerOutput
    {
        $account = $this->accountRepository->findOneById($input->getAccountId());
        $entryId = $this->identityGenerator->generate();
        $entry = Ledger::debit(
            $entryId,
            $account->getId()->getValue(),
            $input->getTransactionId(),
            $input->getAmount(),
        );
        $this->ledgerRepository->create($entry);
        return new DebitLedgerOutput($entry->getId()->getValue());
    }
}
