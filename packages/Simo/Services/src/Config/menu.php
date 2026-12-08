<?php

return [
    [
        'key' => 'services',
        'name' => 'simo-services::app.admin.menu.services',
        'route' => 'admin.simo.services.reservations.index',
        'sort' => 3,
        'icon' => 'icon-calendar',
    ], [
        'key' => 'services.reservations',
        'name' => 'simo-services::app.admin.menu.reservations',
        'route' => 'admin.simo.services.reservations.index',
        'sort' => 1,
        'icon' => '',
    ], [
        'key' => 'services.inquiries',
        'name' => 'simo-services::app.admin.menu.inquiries',
        'route' => 'admin.simo.services.inquiries.index',
        'sort' => 2,
        'icon' => '',
    ], [
        'key' => 'services.catalogue',
        'name' => 'simo-services::app.admin.menu.catalogue',
        'route' => 'admin.simo.services.services.index',
        'sort' => 3,
        'icon' => '',
    ],
];
