<?php
declare(strict_types=1);

namespace DomainEngine\ToolkitBundle;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;
use DomainEngine\ToolkitBundle\DependencyInjection\Compiler\CommandRouterPass;
use DomainEngine\ToolkitBundle\DependencyInjection\ToolkitExtension;

class ToolkitBundle extends AbstractBundle
{
    public function getContainerExtension(): ?ToolkitExtension
    {
        return new ToolkitExtension();
    }

    public function build(ContainerBuilder $container): void
    {
        $container->addCompilerPass(new CommandRouterPass());
    }

    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->import('../config/services.php');
    }
}
