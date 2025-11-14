<?php
declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use DomainEngine\ToolkitBundle\Bus\CommandBus;
use DomainEngine\ToolkitBundle\Bus\EventBus;

return static function (ContainerConfigurator $container): void {
    $services = $container->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->private();

    $services->load('DomainEngine\\ToolkitBundle\\', '../src/')
        ->exclude([
            '../src/ToolkitBundle.php',
            '../src/DependencyInjection/',
            '../src/ValueObject/',
            '../src/Exception/',
        ]);

    $services->alias(CommandBus::class, 'domain_engine.command_bus')
        ->public(false);

    $services->alias(EventBus::class, 'domain_engine.event_bus')
        ->public(false);
};
