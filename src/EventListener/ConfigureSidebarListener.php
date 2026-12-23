<?php

declare(strict_types=1);

namespace Siganushka\AdminBundle\EventListener;

use Knp\Menu\ItemInterface;
use Knp\Menu\Matcher\MatcherInterface;
use Siganushka\AdminBundle\Event\SidebarMenuEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

use function Symfony\Component\String\u;

/**
 * Must run after application listeners, so that styles are applied to the final menu structure.
 */
#[AsEventListener(priority: -128)]
final class ConfigureSidebarListener
{
    public function __construct(private readonly MatcherInterface $matcher)
    {
    }

    public function __invoke(SidebarMenuEvent $event): void
    {
        $this->configure($event->getMenu());
    }

    private function configure(ItemInterface $menu): void
    {
        if ($menu->hasChildren() && $menu->getDisplayChildren()) {
            $classes = $menu->isRoot() || $this->matcher->isAncestor($menu)
                ? ['collapse', 'show']
                : ['collapse'];

            $class = implode(' ', $classes);
            $currentClass = $menu->getChildrenAttribute('class');

            $menu
                ->setUri('#'.$identifier = $this->getAncestorsIdentifier($menu))
                ->setLinkAttribute('data-bs-toggle', 'collapse')
                ->setLinkAttribute('aria-expanded', \in_array('show', $classes) ? 'true' : 'false')
                ->setChildrenAttribute('id', $identifier)
                ->setChildrenAttribute('class', \is_string($currentClass) ? trim($class.' '.$currentClass) : $class)
            ;

            $parentIdentifier = $menu->getParent()?->getChildrenAttribute('id');
            if ($parentIdentifier) {
                $menu->setChildrenAttribute('data-bs-parent', '#'.$parentIdentifier);
            }
        }

        foreach ($menu as $child) {
            $this->configure($child);
        }
    }

    private function getAncestorsIdentifier(ItemInterface $menu): string
    {
        $ancestors = [];

        do {
            $part = u($menu->getName())->kebab()->replaceMatches('/[^a-z0-9]+/', '-')->trim('-')->toString();
            if ('' !== $part) {
                array_unshift($ancestors, $part);
            }
        } while ($menu = $menu->getParent());

        return implode('-', $ancestors);
    }
}
