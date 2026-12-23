<?php

declare(strict_types=1);

namespace Siganushka\AdminBundle\Tests\Menu;

use Knp\Menu\MenuFactory;
use PHPUnit\Framework\TestCase;
use Siganushka\AdminBundle\Event\NavbarMenuEvent;
use Siganushka\AdminBundle\Event\SidebarMenuEvent;
use Siganushka\AdminBundle\Menu\Builder;
use Symfony\Component\EventDispatcher\EventDispatcher;

class BuilderTest extends TestCase
{
    public function testNavbarDispatchesNavbarMenuEvent(): void
    {
        $dispatcher = new EventDispatcher();
        $dispatched = [];

        $dispatcher->addListener(NavbarMenuEvent::class, static function (NavbarMenuEvent $event) use (&$dispatched): void {
            $dispatched[] = $event->getMenu();
            $event->getMenu()->addChild('navbar_child');
        });

        $menu = (new Builder(new MenuFactory(), $dispatcher))->navbar();

        static::assertSame('navbar', $menu->getName());
        static::assertCount(1, $dispatched);
        static::assertSame($menu, $dispatched[0]);
        static::assertNotNull($menu->getChild('navbar_child'));
    }

    public function testSidebarDispatchesSidebarMenuEvent(): void
    {
        $dispatcher = new EventDispatcher();
        $dispatched = [];

        $dispatcher->addListener(SidebarMenuEvent::class, static function (SidebarMenuEvent $event) use (&$dispatched): void {
            $dispatched[] = $event->getMenu();
            $event->getMenu()->addChild('sidebar_child');
        });

        $menu = (new Builder(new MenuFactory(), $dispatcher))->sidebar();

        static::assertSame('sidebar', $menu->getName());
        static::assertCount(1, $dispatched);
        static::assertSame($menu, $dispatched[0]);
        static::assertNotNull($menu->getChild('sidebar_child'));
    }

    public function testBuiltInItemNamesAreTranslatable(): void
    {
        /** @var array<string, string> $translations */
        $translations = require __DIR__.'/../../translations/messages.en.php';

        static::assertArrayHasKey(Builder::NAVBAR_THEME, $translations);
        static::assertArrayHasKey(Builder::NAVBAR_USER, $translations);
        static::assertArrayHasKey(Builder::NAVBAR_USER_LOGOUT, $translations);
    }
}
