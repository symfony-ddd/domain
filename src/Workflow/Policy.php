<?php
declare(strict_types=1);

namespace DDD\Application\Workflow;

use DDD\Application\Command;
use DDD\Application\IntegrationEvent;

abstract class Policy
{
    abstract protected function publish(IntegrationEvent $event): void;

    abstract protected function send(Command $command): void;
}