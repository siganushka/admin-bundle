<?php

declare(strict_types=1);

namespace Siganushka\AdminBundle\Tests\EventListener;

use Knp\Menu\MenuFactory;
use PHPUnit\Framework\TestCase;
use Siganushka\AdminBundle\Event\NavbarMenuEvent;
use Siganushka\AdminBundle\EventListener\NavbarThemeListener;
use Siganushka\AdminBundle\Menu\Builder;

class NavbarThemeListenerTest extends TestCase
{
    public function testThemeItemIsAdded(): void
    {
        $menu = (new MenuFactory())->createItem('navbar');

        (new NavbarThemeListener('custom_theme_cookie'))(new NavbarMenuEvent($menu));

        $theme = $menu->getChild(Builder::NAVBAR_THEME) ?? throw new \LogicException('Theme menu item is missing.');

        static::assertSame('sun-fill', $theme->getExtra('icon'));
        static::assertFalse($theme->getExtra('show_label'));
        static::assertSame('siganushka-admin-theme', $theme->getAttribute('data-controller'));
        static::assertSame('custom_theme_cookie', $theme->getAttribute('data-siganushka-admin-theme-cookie-value'));
        static::assertSame('siganushka-admin-theme#toggle', $theme->getLinkAttribute('data-action'));
    }
}
