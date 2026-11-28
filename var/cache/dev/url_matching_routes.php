<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/' => [[['_route' => 'home', '_controller' => 'App\\Controller\\RentalController::home'], null, null, null, false, false, null]],
        '/cars' => [[['_route' => 'car_list', '_controller' => 'App\\Controller\\RentalController::cars'], null, null, null, false, false, null]],
        '/my-bookings' => [[['_route' => 'my_bookings', '_controller' => 'App\\Controller\\RentalController::myBookings'], null, null, null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/book/([^/]++)(*:21)'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        21 => [
            [['_route' => 'book_car', '_controller' => 'App\\Controller\\RentalController::book'], ['id'], ['GET' => 0, 'POST' => 1], null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
