<?php

declare(strict_types=1);

namespace Siganushka\AdminBundle\Tests;

use PHPUnit\Framework\TestCase;
use Siganushka\AdminBundle\DependencyInjection\Compiler\GlobalsVariablePass;
use Siganushka\AdminBundle\SiganushkaAdminBundle;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class SiganushkaAdminBundleTest extends TestCase
{
    public function testBuildRegistersGlobalsVariablePass(): void
    {
        $container = new ContainerBuilder();

        (new SiganushkaAdminBundle())->build($container);

        $passes = array_map(
            static fn (CompilerPassInterface $pass): string => $pass::class,
            $container->getCompilerPassConfig()->getBeforeOptimizationPasses()
        );

        static::assertContains(GlobalsVariablePass::class, $passes);
    }
}
