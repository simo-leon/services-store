<?php

return [
    [
        'key' => 'general.services',
        'name' => 'simo-services::app.configuration.services.title',
        'info' => 'simo-services::app.configuration.services.info',
        'icon' => 'settings/store.svg',
        'sort' => 10,
    ], [
        'key' => 'general.services.business',
        'name' => 'simo-services::app.configuration.services.business.title',
        'info' => 'simo-services::app.configuration.services.business.title-info',
        'sort' => 1,
        'fields' => [
            [
                'name' => 'business_name',
                'title' => 'simo-services::app.configuration.services.business.business-name',
                'info' => 'simo-services::app.configuration.services.business.business-name-info',
                'type' => 'text',
                'default' => '[Nom de l’entreprise]',
                'channel_based' => true,
            ], [
                'name' => 'whatsapp_number',
                'title' => 'simo-services::app.configuration.services.business.whatsapp-number',
                'info' => 'simo-services::app.configuration.services.business.whatsapp-number-info',
                'type' => 'text',
                'default' => '',
                'channel_based' => true,
            ], [
                'name' => 'phone',
                'title' => 'simo-services::app.configuration.services.business.phone',
                'info' => 'simo-services::app.configuration.services.business.phone-info',
                'type' => 'text',
                'default' => '',
                'channel_based' => true,
            ], [
                'name' => 'address',
                'title' => 'simo-services::app.configuration.services.business.address',
                'info' => 'simo-services::app.configuration.services.business.address-info',
                'type' => 'text',
                'default' => '',
                'channel_based' => true,
                'locale_based' => true,
            ],
        ],
    ], [
        'key' => 'general.services.meta',
        'name' => 'simo-services::app.configuration.services.meta.title',
        'info' => 'simo-services::app.configuration.services.meta.title-info',
        'sort' => 2,
        'fields' => [
            [
                'name' => 'pixel_id',
                'title' => 'simo-services::app.configuration.services.meta.pixel-id',
                'info' => 'simo-services::app.configuration.services.meta.pixel-id-info',
                'type' => 'text',
                'default' => '',
                'channel_based' => true,
            ], [
                'name' => 'domain_verification',
                'title' => 'simo-services::app.configuration.services.meta.domain-verification',
                'info' => 'simo-services::app.configuration.services.meta.domain-verification-info',
                'type' => 'text',
                'default' => '',
                'channel_based' => true,
            ],
        ],
    ], [
        'key' => 'general.services.google',
        'name' => 'simo-services::app.configuration.services.google.title',
        'info' => 'simo-services::app.configuration.services.google.title-info',
        'sort' => 3,
        'fields' => [
            [
                'name' => 'gtm_id',
                'title' => 'simo-services::app.configuration.services.google.gtm-id',
                'info' => 'simo-services::app.configuration.services.google.gtm-id-info',
                'type' => 'text',
                'default' => '',
                'channel_based' => true,
            ],
        ],
    ], [
        'key' => 'general.services.whatsapp-float',
        'name' => 'simo-services::app.configuration.services.whatsapp-float.title',
        'info' => 'simo-services::app.configuration.services.whatsapp-float.title-info',
        'sort' => 4,
        'fields' => [
            [
                'name' => 'enabled',
                'title' => 'simo-services::app.configuration.services.whatsapp-float.enabled',
                'info' => 'simo-services::app.configuration.services.whatsapp-float.enabled-info',
                'type' => 'boolean',
                'default' => true,
            ], [
                'name' => 'teaser',
                'title' => 'simo-services::app.configuration.services.whatsapp-float.teaser',
                'info' => 'simo-services::app.configuration.services.whatsapp-float.teaser-info',
                'type' => 'text',
                'locale_based' => true,
                'default' => '',
            ], [
                'name' => 'message',
                'title' => 'simo-services::app.configuration.services.whatsapp-float.message',
                'info' => 'simo-services::app.configuration.services.whatsapp-float.message-info',
                'type' => 'textarea',
                'locale_based' => true,
                'default' => '',
            ],
        ],
    ],
];
