<?php

namespace App\Application\Identity;

use App\Domain\Identity;

interface IdentityGeneratorInterface
{
    public function generate(): Identity;
}
