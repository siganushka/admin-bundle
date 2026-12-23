<?php

declare(strict_types=1);

namespace Siganushka\AdminBundle\Tests\EventListener;

use Knp\Menu\ItemInterface;
use Knp\Menu\MenuFactory;
use PHPUnit\Framework\TestCase;
use Siganushka\AdminBundle\Event\NavbarMenuEvent;
use Siganushka\AdminBundle\EventListener\NavbarUserListener;
use Siganushka\AdminBundle\Menu\Builder;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Http\Logout\LogoutUrlGenerator;

class NavbarUserListenerTest extends TestCase
{
    public function testNoMenuItemWhenUserIsNotAuthenticated(): void
    {
        $menu = (new MenuFactory())->createItem('navbar');

        $this->listen($menu, null, null);

        static::assertSame([], $menu->getChildren());
    }

    public function testUserAndLogoutItemsAreAdded(): void
    {
        $menu = (new MenuFactory())->createItem('navbar');

        $this->listen($menu, 'admin', '/logout');

        $user = $menu->getChild(Builder::NAVBAR_USER) ?? throw new \LogicException('User menu item is missing.');
        $logout = $user->getChild(Builder::NAVBAR_USER_LOGOUT) ?? throw new \LogicException('Logout menu item is missing.');

        static::assertSame(['%identifier%' => 'admin'], $user->getExtra('translation_params'));
        static::assertSame('/logout', $logout->getUri());
        static::assertSame('text-danger', $logout->getLinkAttribute('class'));
        static::assertSame('box-arrow-right', $logout->getExtra('icon'));
    }

    public function testLogoutItemIsSkippedWhenNoLogoutIsConfigured(): void
    {
        $menu = (new MenuFactory())->createItem('navbar');

        $this->listen($menu, 'admin', null);

        $user = $menu->getChild(Builder::NAVBAR_USER) ?? throw new \LogicException('User menu item is missing.');

        static::assertNull($user->getChild(Builder::NAVBAR_USER_LOGOUT));
    }

    public function testNoMenuItemWithoutTokenStorage(): void
    {
        $menu = (new MenuFactory())->createItem('navbar');

        (new NavbarUserListener())(new NavbarMenuEvent($menu));

        static::assertSame([], $menu->getChildren());
    }

    private function listen(ItemInterface $menu, ?string $identifier, ?string $logoutPath): void
    {
        $tokenStorage = $this->createMock(TokenStorageInterface::class);
        $logoutUrlGenerator = $this->createMock(LogoutUrlGenerator::class);

        if (null === $identifier) {
            $tokenStorage->method('getToken')->willReturn(null);
        } else {
            $user = $this->createMock(UserInterface::class);
            $user->method('getUserIdentifier')->willReturn($identifier);

            $token = $this->createMock(TokenInterface::class);
            $token->method('getUser')->willReturn($user);

            $tokenStorage->method('getToken')->willReturn($token);
        }

        if (null === $logoutPath) {
            $logoutUrlGenerator->method('getLogoutPath')->willThrowException(new \LogicException('No logout configured.'));
        } else {
            $logoutUrlGenerator->method('getLogoutPath')->willReturn($logoutPath);
        }

        (new NavbarUserListener($tokenStorage, $logoutUrlGenerator))(new NavbarMenuEvent($menu));
    }
}
