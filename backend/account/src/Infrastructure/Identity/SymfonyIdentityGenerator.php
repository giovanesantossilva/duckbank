<?php

namespace App\Infrastructure\Identity;

use App\Application\Identity\IdentityGeneratorInterface;
use App\Domain\Identity;
use Symfony\Component\Uid\Uuid;

final class SymfonyIdentityGenerator implements IdentityGeneratorInterface
{
    public function generate(): Identity
    {
        return new Identity(Uuid::v4()->toRfc4122());
    }
}
