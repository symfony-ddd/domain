<?php
declare(strict_types=1);

namespace DomainEngine\ToolkitBundle\Bus;

use DomainEngine\ToolkitBundle\library\DomainEvent;

interface EventBus
{
    public function dispatch(DomainEvent $event): void;
}
