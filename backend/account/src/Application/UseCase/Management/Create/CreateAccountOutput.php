<?php

namespace App\Application\UseCase\Management\Create;

final readonly class CreateAccountOutput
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
