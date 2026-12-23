<?php

declare(strict_types=1);

namespace Siganushka\AdminBundle\Tests\EventListener;

use Knp\Menu\ItemInterface;
use Knp\Menu\Matcher\Matcher;
use Knp\Menu\MenuFactory;
use PHPUnit\Framework\TestCase;
use Siganushka\AdminBundle\Event\SidebarMenuEvent;
use Siganushka\AdminBundle\EventListener\ConfigureSidebarListener;
use Siganushka\AdminBundle\Tests\Fixtures\CurrentUriVoter;

class ConfigureSidebarListenerTest extends TestCase
{
    private MenuFactory $factory;

    protected function setUp(): void
    {
        $this->factory = new MenuFactory();
    }

    public function testRootIsExpandedAndCollapsible(): void
    {
        $menu = $this->createMenu('/admin/catalog/product');

        static::assertSame('#sidebar', $menu->getUri());
        static::assertSame('sidebar', $menu->getChildrenAttribute('id'));
        static::assertSame('collapse show', $menu->getChildrenAttribute('class'));
        static::assertSame('collapse', $menu->getLinkAttribute('data-bs-toggle'));
        static::assertSame('true', $menu->getLinkAttribute('aria-expanded'));
    }

    public function testAncestorOfCurrentItemIsExpanded(): void
    {
        $menu = $this->createMenu('/admin/catalog/product');

        $catalog = $this->requireChild($menu, 'catalog');

        static::assertSame('#sidebar-catalog', $catalog->getUri());
        static::assertSame('sidebar-catalog', $catalog->getChildrenAttribute('id'));
        static::assertSame('collapse show', $catalog->getChildrenAttribute('class'));
        static::assertSame('true', $catalog->getLinkAttribute('aria-expanded'));
        static::assertSame('#sidebar', $catalog->getChildrenAttribute('data-bs-parent'));
    }

    public function testInactiveBranchIsCollapsed(): void
    {
        $menu = $this->createMenu('/admin/catalog/product');

        $order = $this->requireChild($menu, 'order');

        static::assertSame('collapse', $order->getChildrenAttribute('class'));
        static::assertSame('false', $order->getLinkAttribute('aria-expanded'));
    }

    public function testLeafItemKeepsItsUri(): void
    {
        $menu = $this->createMenu('/admin/catalog/product');

        $product = $this->requireChild($this->requireChild($menu, 'catalog'), 'product');

        static::assertSame('/admin/catalog/product', $product->getUri());
        static::assertSame([], $product->getLinkAttributes());
        static::assertSame([], $product->getChildrenAttributes());
    }

    public function testIdentifierIsKebabCased(): void
    {
        $menu = $this->factory->createItem('sidebar');
        $catalog = $menu->addChild('admin.menu.catalog', ['uri' => '/admin/catalog']);
        $option = $catalog->addChild('product_option', ['uri' => '/admin/catalog/product-option']);
        $option->addChild('depth', ['uri' => '/admin/catalog/product-option/depth']);

        $this->listen($menu, '/admin/catalog/product-option/depth');

        static::assertSame('sidebar-admin-menu-catalog-product-option', $option->getChildrenAttribute('id'));
        static::assertSame('#sidebar-admin-menu-catalog-product-option', $option->getUri());
    }

    private function createMenu(string $currentUri): ItemInterface
    {
        $menu = $this->factory->createItem('sidebar');
        $menu->addChild('dashboard', ['uri' => '/admin']);
        $menu->addChild('catalog', ['uri' => '/admin/catalog'])->addChild('product', ['uri' => '/admin/catalog/product']);
        $menu->addChild('order', ['uri' => '/admin/order'])->addChild('order_list', ['uri' => '/admin/order/list']);

        $this->listen($menu, $currentUri);

        return $menu;
    }

    private function listen(ItemInterface $menu, string $currentUri): void
    {
        $matcher = new Matcher([new CurrentUriVoter($currentUri)]);

        (new ConfigureSidebarListener($matcher))(new SidebarMenuEvent($menu));
    }

    private function requireChild(ItemInterface $menu, string $name): ItemInterface
    {
        return $menu->getChild($name) ?? throw new \LogicException(\sprintf('Menu item "%s" is missing.', $name));
    }
}
