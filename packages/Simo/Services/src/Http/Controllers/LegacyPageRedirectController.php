<?php

namespace Simo\Services\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Webkul\Shop\Http\Controllers\PageController;

class LegacyPageRedirectController extends PageController
{
    /**
     * Legacy CMS pages that permanently redirect to the homepage.
     *
     * `return-policy` is a leftover demo page from when squidlux.com
     * hosted a copy of the Jemla store. Search Console shows 4,211
     * external links (jemlaenligne.com + casajemla.com, historical)
     * pointing at it, so Simo approved (2026-12-16) a permanent 301
     * to the homepage instead of serving the stray demo page. The
     * core controller is untouched; the container resolves this
     * subclass wherever the core class is type-hinted or resolved,
     * which also guarantees the redirect wins over the core
     * `page/{slug}` route regardless of route registration order.
     *
     * @var array<int, string>
     */
    protected array $redirectToHome = [
        'return-policy',
    ];

    /**
     * Redirect legacy demo pages to the homepage, serve the rest as core.
     */
    public function view($urlKey): View|RedirectResponse
    {
        if (in_array($urlKey, $this->redirectToHome, true)) {
            return redirect('/', 301);
        }

        return parent::view($urlKey);
    }
}
