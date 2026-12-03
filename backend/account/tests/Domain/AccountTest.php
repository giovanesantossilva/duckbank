<?php

namespace App\Tests\Domain;

use App\Application\Identity\IdentityGeneratorInterface;
use App\Domain\Entity\Account;
use App\Domain\Exception\AccountTypeException;
use App\Infrastructure\Identity\SymfonyIdentityGenerator;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

class AccountTest extends TestCase
{
    private IdentityGeneratorInterface $identityGenerator;

    public function setUp(): void
    {
        $this->identityGenerator = new SymfonyIdentityGenerator();
    }

    public function testShouldBeAbleToCreateAccount(): void
    {
        $accountId = $this->identityGenerator->generate();
        $expectedCustomerId = Uuid::v4();
        $expectedNumber = '123456-7';
        $expectedType = 'CHECKING';
        $expectedStatus = 'PENDING';
        $expectedCurrency = 'BRL';
        $account = Account::create($accountId, $expectedCustomerId, $expectedNumber, $expectedType, $expectedCurrency);
        $this->assertNotNull($account);
        $this->assertNotNull($account->getId());
        $this->assertEquals($expectedCustomerId, $account->getCustomerId()->getValue());
        $this->assertSame($expectedNumber, $account->getNumber()->getValue());
        $this->assertSame($expectedType, $account->getType()->getValue());
        $this->assertSame($expectedStatus, $account->getStatus()->getValue());
        $this->assertSame($expectedCurrency, $account->getCurrency()->getValue());
    }

    public function testShouldNotBeAbleToCreateAccountWithInvalidType()
    {
        $accountId = $this->identityGenerator->generate();
        $expectedCustomerId = Uuid::v4();
        $expectedNumber = '123456-7';
        $expectedType = 'INVALID';
        $expectedCurrency = 'BRL';
        $this->expectException(AccountTypeException::class);
        Account::create($accountId, $expectedCustomerId, $expectedNumber, $expectedType, $expectedCurrency);
    }

    public function testShouldBeAbleToActivateAccount(): void
    {
        $accountId = $this->identityGenerator->generate();
        $expectedCustomerId = Uuid::v4();
        $expectedNumber = '123456-7';
        $expectedType = 'CHECKING';
        $expectedStatus = 'ACTIVE';
        $expectedCurrency = 'BRL';
        $account = Account::create($accountId, $expectedCustomerId, $expectedNumber, $expectedType, $expectedCurrency);
        $account->activate();
        $this->assertNotNull($account);
        $this->assertNotNull($account->getId());
        $this->assertEquals($expectedCustomerId, $account->getCustomerId()->getValue());
        $this->assertSame($expectedNumber, $account->getNumber()->getValue());
        $this->assertSame($expectedType, $account->getType()->getValue());
        $this->assertSame($expectedStatus, $account->getStatus()->getValue());
        $this->assertSame($expectedCurrency, $account->getCurrency()->getValue());
    }

    public function testShouldBeAbleToBlockAccount(): void
    {
        $accountId = $this->identityGenerator->generate();
        $expectedCustomerId = Uuid::v4();
        $expectedNumber = '123456-7';
        $expectedType = 'CHECKING';
        $expectedStatus = 'BLOCKED';
        $expectedCurrency = 'BRL';
        $account = Account::create($accountId, $expectedCustomerId, $expectedNumber, $expectedType, $expectedCurrency);
        $account->activate();
        $account->block();
        $this->assertNotNull($account);
        $this->assertNotNull($account->getId());
        $this->assertEquals($expectedCustomerId, $account->getCustomerId()->getValue());
        $this->assertSame($expectedNumber, $account->getNumber()->getValue());
        $this->assertSame($expectedType, $account->getType()->getValue());
        $this->assertSame($expectedStatus, $account->getStatus()->getValue());
        $this->assertSame($expectedCurrency, $account->getCurrency()->getValue());
    }

    public function testShouldBeAbleToUnblockAccount(): void
    {
        $accountId = $this->identityGenerator->generate();
        $expectedCustomerId = Uuid::v4();
        $expectedNumber = '123456-7';
        $expectedType = 'CHECKING';
        $expectedStatus = 'ACTIVE';
        $expectedCurrency = 'BRL';
        $account = Account::create($accountId, $expectedCustomerId, $expectedNumber, $expectedType, $expectedCurrency);
        $account->activate();
        $account->block();
        $account->unblock();
        $this->assertNotNull($account);
        $this->assertNotNull($account->getId());
        $this->assertEquals($expectedCustomerId, $account->getCustomerId()->getValue());
        $this->assertSame($expectedNumber, $account->getNumber()->getValue());
        $this->assertSame($expectedType, $account->getType()->getValue());
        $this->assertSame($expectedStatus, $account->getStatus()->getValue());
        $this->assertSame($expectedCurrency, $account->getCurrency()->getValue());
    }
}
