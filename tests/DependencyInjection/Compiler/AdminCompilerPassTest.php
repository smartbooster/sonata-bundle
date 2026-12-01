<?php

namespace Smart\SonataBundle\Tests\DependencyInjection\Compiler;

use PHPUnit\Framework\TestCase;
use Smart\SonataBundle\Admin\SmartAdminInterface;
use Smart\SonataBundle\DependencyInjection\Compiler\AdminCompilerPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;

/**
 * vendor/bin/simple-phpunit tests/DependencyInjection/Compiler/AdminCompilerPassTest.php
 */
class AdminCompilerPassTest extends TestCase
{
    public function testSmartAdminReceivesSetters(): void
    {
        $container = new ContainerBuilder();
        $container->setDefinition('app.admin.smart', (new Definition(StubSmartAdmin::class))->addTag('sonata.admin'));

        (new AdminCompilerPass())->process($container);

        $calls = array_column($container->getDefinition('app.admin.smart')->getMethodCalls(), 0);
        $this->assertSame(['setTokenManager', 'setContainer'], $calls);
    }

    public function testNonSmartAdminIsIgnored(): void
    {
        $container = new ContainerBuilder();
        $container->setDefinition('app.admin.other', (new Definition(\stdClass::class))->addTag('sonata.admin'));
        $container->setDefinition('app.admin.unknown', (new Definition('App\\Unknown\\Admin'))->addTag('sonata.admin'));

        (new AdminCompilerPass())->process($container);

        $this->assertSame([], $container->getDefinition('app.admin.other')->getMethodCalls());
        $this->assertSame([], $container->getDefinition('app.admin.unknown')->getMethodCalls());
    }
}

/**
 * class_implements() on an interface does not list itself, so a concrete (abstract) class is needed
 */
abstract class StubSmartAdmin implements SmartAdminInterface
{
}
