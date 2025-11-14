<?php
declare(strict_types=1);

namespace DomainEngine\ToolkitBundle\Bridge;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use DomainEngine\ToolkitBundle\Bus\CommandBus;
use DomainEngine\ToolkitBundle\library\Command;

final class DefaultCommandBus implements CommandBus
{
    /**
     * @param array<class-string, callable>  $handlers
     */
    public function __construct(
        #[Autowire(service: 'domain_engine.command.handler')]
        private readonly array $handlers = [],
    ) {
    }

    public function dispatch(Command $command): void
    {
        ($this->handlers[get_class($command)])($command);
    }
}