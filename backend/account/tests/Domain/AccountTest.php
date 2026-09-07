<?php

namespace App\Tests\Domain;

use App\Domain\Account\Account;
use App\Domain\Account\AccountTypeException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

class AccountTest extends TestCase
{
    public function testShouldBeAbleToCreateAccount(): void
    {
        $expectedCustomerId = Uuid::v4();
        $expectedNumber = '123456-7';
        $expectedType = 'CHECKING';
        $expectedStatus = 'PENDING';
        $expectedCurrency = 'BRL';
        $account = Account::create($expectedCustomerId, $expectedNumber, $expectedType, $expectedCurrency);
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
        $expectedCustomerId = Uuid::v4();
        $expectedNumber = '123456-7';
        $expectedType = 'INVALID';
        $expectedCurrency = 'BRL';
        $this->expectException(AccountTypeException::class);
        Account::create($expectedCustomerId, $expectedNumber, $expectedType, $expectedCurrency);
    }

    public function testShouldBeAbleToActivateAccount(): void
    {
        $expectedCustomerId = Uuid::v4();
        $expectedNumber = '123456-7';
        $expectedType = 'CHECKING';
        $expectedStatus = 'ACTIVE';
        $expectedCurrency = 'BRL';
        $account = Account::create($expectedCustomerId, $expectedNumber, $expectedType, $expectedCurrency);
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
        $expectedCustomerId = Uuid::v4();
        $expectedNumber = '123456-7';
        $expectedType = 'CHECKING';
        $expectedStatus = 'BLOCKED';
        $expectedCurrency = 'BRL';
        $account = Account::create($expectedCustomerId, $expectedNumber, $expectedType, $expectedCurrency);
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
        $expectedCustomerId = Uuid::v4();
        $expectedNumber = '123456-7';
        $expectedType = 'CHECKING';
        $expectedStatus = 'ACTIVE';
        $expectedCurrency = 'BRL';
        $account = Account::create($expectedCustomerId, $expectedNumber, $expectedType, $expectedCurrency);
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
