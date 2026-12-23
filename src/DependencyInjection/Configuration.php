<?php

declare(strict_types=1);

namespace Siganushka\AdminBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    /**
     * @return TreeBuilder<'array'>
     */
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('siganushka_admin');
        $rootNode = $treeBuilder->getRootNode();

        $rootNode->children()
            ->scalarNode('theme_cookie')
                ->defaultValue('siganushka_admin_theme')
                ->cannotBeEmpty()
            ->end()
            ->scalarNode('collapse_cookie')
                ->defaultValue('siganushka_admin_collapse')
                ->cannotBeEmpty()
            ->end()
        ;

        return $treeBuilder;
    }
}
