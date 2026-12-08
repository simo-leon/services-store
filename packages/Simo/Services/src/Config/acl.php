<?php

return [
    [
        'key' => 'services',
        'name' => 'simo-services::app.admin.acl.services',
        'route' => 'admin.simo.services.reservations.index',
        'sort' => 3,
    ], [
        'key' => 'services.reservations',
        'name' => 'simo-services::app.admin.acl.reservations',
        'route' => [
            'admin.simo.services.reservations.index',
            'admin.simo.services.reservations.show',
            'admin.simo.services.reservations.update',
        ],
        'sort' => 1,
    ], [
        'key' => 'services.inquiries',
        'name' => 'simo-services::app.admin.acl.inquiries',
        'route' => [
            'admin.simo.services.inquiries.index',
            'admin.simo.services.inquiries.show',
            'admin.simo.services.inquiries.update',
        ],
        'sort' => 2,
    ], [
        'key' => 'services.catalogue',
        'name' => 'simo-services::app.admin.acl.catalogue',
        'route' => [
            'admin.simo.services.services.index',
            'admin.simo.services.services.edit',
            'admin.simo.services.services.update',
        ],
        'sort' => 3,
    ],
];
