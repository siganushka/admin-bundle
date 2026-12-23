<?php

declare(strict_types=1);

namespace Siganushka\AdminBundle\EventListener;

use Siganushka\AdminBundle\Event\NavbarMenuEvent;
use Siganushka\AdminBundle\Menu\Builder;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Http\Logout\LogoutUrlGenerator;

#[AsEventListener(priority: -16)]
final class NavbarUserListener
{
    public function __construct(
        private readonly ?TokenStorageInterface $tokenStorage = null,
        private readonly ?LogoutUrlGenerator $urlGenerator = null)
    {
    }

    public function __invoke(NavbarMenuEvent $event): void
    {
        $user = $this->tokenStorage?->getToken()?->getUser();
        if (!$user) {
            return;
        }

        $menu = $event->getMenu()
            ->addChild(Builder::NAVBAR_USER)
            ->setExtra('translation_params', ['%identifier%' => $user->getUserIdentifier()])
        ;

        try {
            $logoutUrl = $this->urlGenerator?->getLogoutPath();
        } catch (\LogicException) {
            return;
        }

        if (null === $logoutUrl) {
            return;
        }

        $menu->addChild(Builder::NAVBAR_USER_LOGOUT)
            ->setUri($logoutUrl)
            ->setLinkAttribute('class', 'text-danger')
            ->setExtra('icon', 'box-arrow-right')
        ;
    }
}
