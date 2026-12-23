<?php

declare(strict_types=1);

namespace Siganushka\AdminBundle\EventListener;

use Knp\Menu\ItemInterface;
use Siganushka\AdminBundle\Event\NavbarMenuEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

/**
 * Must run after application listeners, so that styles are applied to the final menu structure.
 */
#[AsEventListener(priority: -128)]
final class ConfigureNavbarListener
{
    public function __invoke(NavbarMenuEvent $event): void
    {
        $menu = $event->getMenu();
        $menu->setChildrenAttribute('class', $this->prependClass('navbar-nav flex-row flex-wrap ms-auto', $menu->getChildrenAttribute('class')));

        foreach ($menu as $child) {
            if ($child->hasChildren() && $child->getDisplayChildren()) {
                $this->configureDropdown($child);
            } else {
                $this->configureNavitem($child);
            }
        }
    }

    private function configureNavitem(ItemInterface $menu): void
    {
        $menu->setAttribute('class', $this->prependClass('nav-item', $menu->getAttribute('class')));
        $menu->setLinkAttribute('class', $this->prependClass('nav-link d-flex align-items-center px-2', $menu->getLinkAttribute('class')));
    }

    private function configureDropdown(ItemInterface $menu): void
    {
        $class = $menu->getExtra('show_label', true)
            ? 'nav-link d-flex align-items-center px-2 dropdown-toggle'
            : 'nav-link d-flex align-items-center px-2';

        $menu->setLinkAttribute('data-bs-toggle', 'dropdown');
        $menu->setLinkAttribute('aria-expanded', 'false');

        $menu->setAttribute('class', $this->prependClass('nav-item dropdown', $menu->getAttribute('class')));
        $menu->setLinkAttribute('class', $this->prependClass($class, $menu->getLinkAttribute('class')));
        $menu->setChildrenAttribute('class', $this->prependClass('dropdown-menu dropdown-menu-end shadow', $menu->getChildrenAttribute('class')));

        foreach ($menu as $child) {
            $child->setLinkAttribute('class', $this->prependClass('dropdown-item d-flex align-items-center', $child->getLinkAttribute('class')));
        }
    }

    private function prependClass(string $class, mixed $current): string
    {
        return \is_string($current) ? trim($class.' '.$current) : $class;
    }
}
