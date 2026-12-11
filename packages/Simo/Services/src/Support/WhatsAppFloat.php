<?php

namespace Simo\Services\Support;

use Simo\Services\Repositories\CityPageRepository;
use Simo\Services\Repositories\ServiceRepository;

class WhatsAppFloat
{
    /**
     * Whether the floating WhatsApp button is enabled in the admin
     * configuration. Defaults to enabled when never configured.
     */
    public static function isEnabled(): bool
    {
        $value = core()->getConfigData('general.services.whatsapp-float.enabled');

        if ($value === null || $value === '') {
            return true;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * The business WhatsApp number in wa.me format, from the same admin
     * configuration as every other wa.me link on the site. Empty when no
     * number is configured, in which case the button must not render.
     */
    public static function number(): string
    {
        return PhoneHelper::businessConfig()['whatsapp'];
    }

    /**
     * The teaser bubble text: the admin-configured text for the current
     * locale, or the default translation when it is left empty.
     */
    public static function teaser(): string
    {
        $configured = trim((string) core()->getConfigData('general.services.whatsapp-float.teaser'));

        return $configured !== '' ? $configured : trans('simo-services::app.shop.whatsapp-float.teaser');
    }

    /**
     * The pre-filled WhatsApp message for the current page. On the
     * homepage and on pages without a meaningful label it is the generic
     * message; everywhere else the template gets the page label and the
     * page URL. The admin-configured template (current locale) wins when
     * it is set, otherwise the default translation is used.
     */
    public static function message(): string
    {
        $label = self::contextLabel();

        if ($label === null) {
            return trans('simo-services::app.shop.whatsapp-float.message-generic');
        }

        $template = trim((string) core()->getConfigData('general.services.whatsapp-float.message'));

        if ($template === '') {
            $template = trans('simo-services::app.shop.whatsapp-float.message');
        }

        return str_replace([':page', ':url'], [$label, url()->current()], $template);
    }

    /**
     * The full wa.me link for the current page, message URL-encoded.
     */
    public static function url(): string
    {
        return 'https://wa.me/'.self::number().'?text='.urlencode(self::message());
    }

    /**
     * Human label for the current page in the current locale: the service
     * name on a service page, the pillar / city / guide title on those
     * pages, a short page label elsewhere, null on the homepage and on
     * pages without a meaningful label.
     */
    public static function contextLabel(): ?string
    {
        $route = request()->route();

        if (! $route) {
            return null;
        }

        $name = (string) $route->getName();

        if ($name === 'simo.services.show') {
            return self::serviceName((string) $route->parameter('slug'));
        }

        if (str_starts_with($name, 'simo.services.pillar.')) {
            $category = substr($name, strlen('simo.services.pillar.'));

            return trans('simo-services::app.shop.categories.'.$category);
        }

        if ($name === 'simo.cities.show') {
            return self::cityName((string) $route->parameter('slug'));
        }

        if ($name === 'simo.guides.show') {
            return trans('simo-services::app.shop.guides.'.(string) $route->parameter('slug').'.title');
        }

        return match ($name) {
            'simo.catalogues.index' => trans('simo-services::app.shop.whatsapp-float.catalogues-label'),
            'simo.estimator.index' => trans('simo-services::app.shop.whatsapp-float.estimator-label'),
            'simo.reservations.create' => trans('simo-services::app.shop.whatsapp-float.reservation-label'),
            default => null,
        };
    }

    /**
     * Localized service name for a slug, resolved once per request.
     */
    protected static function serviceName(string $slug): ?string
    {
        static $cache = [];

        if (! array_key_exists($slug, $cache)) {
            $service = app(ServiceRepository::class)->findActiveBySlug($slug);

            $cache[$slug] = $service ? $service->nameFor() : null;
        }

        return $cache[$slug];
    }

    /**
     * Localized city name for a slug, resolved once per request.
     */
    protected static function cityName(string $slug): ?string
    {
        static $cache = [];

        if (! array_key_exists($slug, $cache)) {
            $city = app(CityPageRepository::class)->findActiveBySlug($slug);

            $cache[$slug] = $city ? $city->nameFor() : null;
        }

        return $cache[$slug];
    }
}
