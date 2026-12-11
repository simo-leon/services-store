<?php

namespace Simo\Services\Core;

use Webkul\Core\Contracts\Currency;
use Webkul\Core\Core;

/**
 * Core that formats prices with Western (Latin) digits in every locale.
 *
 * Bagisto builds its currency formatter from the app locale, so in the
 * Arabic locale prices render with Eastern Arabic digits (٩٨٠٫٠٠).
 * Squidlux wants Western digits (980.00) while keeping Arabic text and
 * the RTL layout, so this subclass transliterates the Eastern digits
 * (and Arabic separators) in the formatted price to their Western
 * equivalents. Every other part of the formatting — currency symbol,
 * symbol position, custom separators — is left exactly as core
 * produces it, and locales that already use Western digits are
 * untouched because their output contains no Eastern characters.
 */
class LatinDigitsCore extends Core
{
    /**
     * Eastern Arabic digits and separators mapped to their Western forms.
     */
    protected const WESTERN_DIGITS_MAP = [
        '٠' => '0',
        '١' => '1',
        '٢' => '2',
        '٣' => '3',
        '٤' => '4',
        '٥' => '5',
        '٦' => '6',
        '٧' => '7',
        '٨' => '8',
        '٩' => '9',
        '۰' => '0',
        '۱' => '1',
        '۲' => '2',
        '۳' => '3',
        '۴' => '4',
        '۵' => '5',
        '۶' => '6',
        '۷' => '7',
        '۸' => '8',
        '۹' => '9',
        '٬' => ',',
        '٫' => '.',
    ];

    /**
     * Format currency with Western digits.
     */
    public function formatCurrency(?float $price, Currency $currency): string
    {
        return strtr(parent::formatCurrency($price, $currency), self::WESTERN_DIGITS_MAP);
    }
}
