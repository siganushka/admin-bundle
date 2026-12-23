<?php

declare(strict_types=1);

namespace Siganushka\AdminBundle\Menu;

use Knp\Menu\FactoryInterface;
use Knp\Menu\ItemInterface;
use Siganushka\AdminBundle\Event\AbstractMenuEvent;
use Siganushka\AdminBundle\Event\NavbarMenuEvent;
use Siganushka\AdminBundle\Event\SidebarMenuEvent;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

class Builder
{
    public const NAVBAR_THEME = 'siganushka_admin.navbar.theme';
    public const NAVBAR_USER = 'siganushka_admin.navbar.user';
    public const NAVBAR_USER_LOGOUT = 'siganushka_admin.navbar.user.logout';

    public function __construct(
        private readonly FactoryInterface $factory,
        private readonly EventDispatcherInterface $eventDispatcher)
    {
    }

    public function navbar(): ItemInterface
    {
        return $this->build(__FUNCTION__, NavbarMenuEvent::class);
    }

    public function sidebar(): ItemInterface
    {
        return $this->build(__FUNCTION__, SidebarMenuEvent::class);
    }

    /**
     * @param class-string<AbstractMenuEvent> $eventClass
     */
    private function build(string $name, string $eventClass): ItemInterface
    {
        $item = $this->factory->createItem($name);

        $this->eventDispatcher->dispatch(new $eventClass($item));

        return $item;
    }
}
