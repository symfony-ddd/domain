<?php

namespace DDD\Application\Workflow;

use DDD\Application\Command;
use DDD\Application\IntegrationEvent;

/**
 * “The process manager listens for messages indicating completion of work,
 * updates its state, and issues commands to other components to perform next steps.”
 */
abstract class ProcessManager extends Policy
{
    abstract protected function end(): void;
}