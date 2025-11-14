<?php
declare(strict_types=1);

namespace DomainEngine\ToolkitBundle\Bus;

use DomainEngine\library\Command;

interface CommandBus
{
    public function dispatch(Command $command): void;
}
