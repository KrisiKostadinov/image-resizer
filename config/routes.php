<?php

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        $builder->connect('/', ['controller' => 'Index', 'action' => 'home']);
        $builder->connect('/about-us', ['controller' => 'Index', 'action' => 'aboutUs']);

        $builder->fallbacks();
    });
};
