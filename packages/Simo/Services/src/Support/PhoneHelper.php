<?php

namespace Simo\Services\Support;

class PhoneHelper
{
    /**
     * Normalize a Moroccan phone number into WhatsApp wa.me format (e.g. 212664880065).
     */
    public static function normalizeWhatsApp(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '00212')) {
            return substr($digits, 2);
        }

        if (str_starts_with($digits, '2120')) {
            return '212'.substr($digits, 4);
        }

        if (str_starts_with($digits, '0') && strlen($digits) >= 9) {
            return '212'.substr($digits, 1);
        }

        return $digits;
    }

    /**
     * Normalize phone digits to compare local (06...) and international (+2126...) formats.
     */
    public static function normalizeComparable(?string $phone): string
    {
        return self::normalizeWhatsApp($phone);
    }

    /**
     * Read Squidlux business settings from Bagisto core config with localized fallbacks.
     */
    public static function businessConfig(): array
    {
        $name = trim((string) core()->getConfigData('general.services.business.business_name'));
        $phone = trim((string) core()->getConfigData('general.services.business.phone'));
        $whatsapp = trim((string) core()->getConfigData('general.services.business.whatsapp_number'));
        $address = trim((string) core()->getConfigData('general.services.business.address'));

        return [
            'name' => $name !== '' ? $name : trans('simo-services::app.shop.brand.name-latin'),
            'phone' => $phone !== '' ? $phone : trans('simo-services::app.shop.common.phone'),
            'whatsapp' => $whatsapp !== '' ? self::normalizeWhatsApp($whatsapp) : self::normalizeWhatsApp($phone),
            'address' => $address !== '' ? $address : trans('simo-services::app.shop.common.address'),
        ];
    }
}
