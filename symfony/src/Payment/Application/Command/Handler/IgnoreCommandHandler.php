<?php

declare(strict_types=1);

namespace App\Payment\Application\Command\Handler;

use App\Payment\Application\Command\IgnoreCommand;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class IgnoreCommandHandler
{
    public function __invoke(IgnoreCommand $command): void
    {
        // Intentionally left blank to ignore the command
    }
}
