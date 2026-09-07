<?php

namespace App\Domain;

class Entity
{
    public function __construct(
        private readonly Identity $id
    )
    {
    }

    public function getId(): Identity
    {
        return $this->id;
    }
}
