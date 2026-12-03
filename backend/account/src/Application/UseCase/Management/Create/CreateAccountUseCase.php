<?php

namespace App\Application\UseCase\Management\Create;

use App\Application\Identity\IdentityGeneratorInterface;
use App\Application\Repository\AccountRepositoryInterface;
use App\Domain\Entity\Account;

final readonly class CreateAccountUseCase
{
    public function __construct(
        private IdentityGeneratorInterface $identityGenerator,
        private AccountRepositoryInterface $accountRepository
    )
    {
    }

    public function execute(CreateAccountInput $input): CreateAccountOutput
    {
        $accountId = $this->identityGenerator->generate();
        $account = Account::create(
            $accountId,
            $input->getCustomerId(),
            $input->getAccountNumber(),
            $input->getAccountType(),
            $input->getCurrency()
        );
        $this->accountRepository->create($account);
        return new CreateAccountOutput($account->getId()->getValue());
    }
}
