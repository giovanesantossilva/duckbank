<?php

namespace App\Domain\Account;

enum AccountStatus: string
{
    case PENDING = 'PENDING';
    case ACTIVE = 'ACTIVE';
    case BLOCKED = 'BLOCKED';
    case CLOSED = 'CLOSED';

    /**
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }
}
