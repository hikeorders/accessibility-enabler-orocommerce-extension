<?php

namespace HikeOrders\Bundle\A11YEnablerBundle\DependencyInjection;

use Oro\Bundle\ConfigBundle\DependencyInjection\SettingsBuilder;
use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    const WIDGET_ID_KEY = 'widget_id';


    #[\Override]
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('hike_orders_a11_y_enabler');

        $rootNode = $treeBuilder->getRootNode();

        SettingsBuilder::append(
            $rootNode,
            [
                // General
                self::WIDGET_ID_KEY => [
                    'type' => 'string',
                    'value' => '',
                ],
            ]
        );

        return $treeBuilder;
    }

}
