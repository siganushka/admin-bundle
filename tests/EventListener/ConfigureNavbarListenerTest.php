<?php

declare(strict_types=1);

namespace Siganushka\AdminBundle\Tests\EventListener;

use Knp\Menu\ItemInterface;
use Knp\Menu\MenuFactory;
use PHPUnit\Framework\TestCase;
use Siganushka\AdminBundle\Event\NavbarMenuEvent;
use Siganushka\AdminBundle\EventListener\ConfigureNavbarListener;

class ConfigureNavbarListenerTest extends TestCase
{
    private MenuFactory $factory;
    private ConfigureNavbarListener $listener;

    protected function setUp(): void
    {
        $this->factory = new MenuFactory();
        $this->listener = new ConfigureNavbarListener();
    }

    public function testRootChildrenClassIsApplied(): void
    {
        $menu = $this->createMenu();

        static::assertSame('navbar-nav flex-row flex-wrap ms-auto', $menu->getChildrenAttribute('class'));
    }

    public function testNavitemClassesAreApplied(): void
    {
        $menu = $this->createMenu();

        $item = $this->requireChild($menu, 'item');

        static::assertSame('nav-item', $item->getAttribute('class'));
        static::assertSame('nav-link d-flex align-items-center px-2', $item->getLinkAttribute('class'));
    }

    public function testNavitemKeepsExistingClass(): void
    {
        $menu = $this->createMenu();
        $menu->addChild('legacy')->setAttribute('class', 'custom');

        $this->listen($menu);

        static::assertSame('nav-item custom', $this->requireChild($menu, 'legacy')->getAttribute('class'));
    }

    public function testDropdownClassesAreApplied(): void
    {
        $menu = $this->createMenu();

        $dropdown = $this->requireChild($menu, 'dropdown');

        static::assertSame('nav-item dropdown', $dropdown->getAttribute('class'));
        static::assertSame('nav-link d-flex align-items-center px-2 dropdown-toggle', $dropdown->getLinkAttribute('class'));
        static::assertSame('dropdown', $dropdown->getLinkAttribute('data-bs-toggle'));
        static::assertSame('false', $dropdown->getLinkAttribute('aria-expanded'));
        static::assertSame('dropdown-menu dropdown-menu-end shadow', $dropdown->getChildrenAttribute('class'));
        static::assertSame('dropdown-item d-flex align-items-center', $this->requireChild($dropdown, 'dropdown_child')->getLinkAttribute('class'));
    }

    public function testDropdownWithoutLabelHasNoToggleClass(): void
    {
        $menu = $this->createMenu();
        $menu->addChild('icon', ['uri' => '/icon'])
            ->setExtra('show_label', false)
            ->addChild('icon_child', ['uri' => '/icon/child'])
        ;

        $this->listen($menu);

        $icon = $this->requireChild($menu, 'icon');

        static::assertSame('nav-link d-flex align-items-center px-2', $icon->getLinkAttribute('class'));
        static::assertSame('dropdown', $icon->getLinkAttribute('data-bs-toggle'));
    }

    private function createMenu(): ItemInterface
    {
        $menu = $this->factory->createItem('navbar');
        $menu->addChild('item', ['uri' => '/item']);
        $menu->addChild('dropdown', ['uri' => '/dropdown'])->addChild('dropdown_child', ['uri' => '/dropdown/child']);

        $this->listen($menu);

        return $menu;
    }

    private function listen(ItemInterface $menu): void
    {
        ($this->listener)(new NavbarMenuEvent($menu));
    }

    private function requireChild(ItemInterface $menu, string $name): ItemInterface
    {
        return $menu->getChild($name) ?? throw new \LogicException(\sprintf('Menu item "%s" is missing.', $name));
    }
}
