<?php

namespace App\Domain\Enum;

enum EntryType: string
{
    case CREDIT = 'CREDIT';
    case DEBIT = 'DEBIT';

    /**
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }
}
