<?php
declare(strict_types=1);

namespace DomainEngine\ToolkitBundle\Tests\Integration;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use DomainEngine\ToolkitBundle\ToolkitBundle;

class ToolkitBundleTest extends KernelTestCase
{
    public function testBundleIsLoaded(): void
    {
        self::bootKernel();

        $bundles = self::$kernel->getBundles();
        $this->assertInstanceOf(ToolkitBundle::class, $bundles['ToolkitBundle'] ?? null);
    }
}
