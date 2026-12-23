<?php

declare(strict_types=1);

namespace Siganushka\AdminBundle\Tests\DependencyInjection\Compiler;

use PHPUnit\Framework\TestCase;
use Siganushka\AdminBundle\DependencyInjection\Compiler\GlobalsVariablePass;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class GlobalsVariablePassTest extends TestCase
{
    public function testGlobalsAreAddedToTwig(): void
    {
        $container = new ContainerBuilder();
        $container->setParameter('siganushka_admin.theme_cookie', 'theme_cookie');
        $container->setParameter('siganushka_admin.collapse_cookie', 'collapse_cookie');
        $container->register('twig', \stdClass::class);

        (new GlobalsVariablePass())->process($container);

        static::assertSame([
            ['addGlobal', ['siganushka_admin_theme_cookie', 'theme_cookie']],
            ['addGlobal', ['siganushka_admin_collapse_cookie', 'collapse_cookie']],
        ], $container->getDefinition('twig')->getMethodCalls());
    }

    public function testParametersAreNotRequiredWithoutTwig(): void
    {
        $container = new ContainerBuilder();

        (new GlobalsVariablePass())->process($container);

        static::assertFalse($container->hasDefinition('twig'));
    }
}
