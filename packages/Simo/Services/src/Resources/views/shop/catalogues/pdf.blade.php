<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <style>
        body { font-family: dejavusans; font-size: 11pt; color: #1f2937; }
        h1 { font-size: 26pt; color: #1e3a5f; margin: 0 0 6px 0; }
        h2 { font-size: 15pt; color: #1e3a5f; border-bottom: 2px solid #f59e0b; padding-bottom: 4px; margin: 22px 0 10px 0; }
        .cover-img { width: 100%; border-radius: 8px; }
        .subtitle { font-size: 12pt; color: #4b5563; margin: 0 0 4px 0; }
        .meta { font-size: 10pt; color: #6b7280; }
        .badge { display: inline-block; background: #f59e0b; color: #ffffff; font-size: 10pt; font-weight: bold; padding: 4px 10px; border-radius: 20px; margin-top: 10px; }
        table.services { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.services th { background: #1e3a5f; color: #ffffff; font-size: 11pt; padding: 8px; text-align: right; }
        table.services td { border-bottom: 1px solid #e5e7eb; padding: 8px; vertical-align: top; }
        table.services td.price { white-space: nowrap; font-weight: bold; color: #1e3a5f; text-align: left; }
        .service-name { font-weight: bold; font-size: 11pt; }
        .service-desc { font-size: 9.5pt; color: #4b5563; margin-top: 2px; }
        .service-note { font-size: 9.5pt; color: #92400e; margin-top: 2px; }
        .steps td { width: 50%; vertical-align: top; padding: 6px; }
        .contact { background: #fef3c7; border: 1px solid #f59e0b; border-radius: 8px; padding: 12px; margin-top: 18px; }
        .contact p { margin: 3px 0; font-size: 11pt; }
    </style>
</head>
<body>
    <img class="cover-img" src="{{ $imagePath }}" alt="{{ $name }}" />

    <h1>@lang('simo-services::app.shop.catalogues.cover-title', ['name' => $name])</h1>
    <p class="subtitle">{{ $description }}</p>
    <p class="meta">@lang('simo-services::app.shop.common.devis-24h') · @lang('simo-services::app.shop.common.no-payment')</p>
    <span class="badge">{{ $services->count() }} @lang('simo-services::app.shop.catalogues.services-count', ['count' => $services->count()])</span>

    <h2>@lang('simo-services::app.shop.catalogues.services-title')</h2>
    <table class="services">
        <tr>
            <th>@lang('simo-services::app.shop.nav.services')</th>
            <th>@lang('simo-services::app.shop.services.from')</th>
        </tr>
        @foreach ($services as $service)
            <tr>
                <td>
                    <div class="service-name">{{ $service->nameFor('ar') }}</div>
                    <div class="service-desc">{{ $service->descriptionFor('ar') }}</div>
                    @if ($service->noteFor('ar'))
                        <div class="service-note">{{ $service->noteFor('ar') }}</div>
                    @endif
                </td>
                <td class="price">{{ $service->priceLabel('ar') }}</td>
            </tr>
        @endforeach
    </table>

    <h2>@lang('simo-services::app.shop.pages.how-it-works.title')</h2>
    <table class="steps">
        <tr>
            <td><strong>@lang('simo-services::app.shop.pages.how-it-works.step-1-title')</strong><br />@lang('simo-services::app.shop.pages.how-it-works.step-1-text')</td>
            <td><strong>@lang('simo-services::app.shop.pages.how-it-works.step-2-title')</strong><br />@lang('simo-services::app.shop.pages.how-it-works.step-2-text')</td>
        </tr>
        <tr>
            <td><strong>@lang('simo-services::app.shop.pages.how-it-works.step-3-title')</strong><br />@lang('simo-services::app.shop.pages.how-it-works.step-3-text')</td>
            <td><strong>@lang('simo-services::app.shop.pages.how-it-works.step-4-title')</strong><br />@lang('simo-services::app.shop.pages.how-it-works.step-4-text')</td>
        </tr>
    </table>

    <div class="contact">
        <p><strong>@lang('simo-services::app.shop.catalogues.contact-title')</strong></p>
        <p>@lang('simo-services::app.shop.catalogues.contact-site')</p>
        <p>@lang('simo-services::app.shop.catalogues.contact-whatsapp')</p>
    </div>
</body>
</html>
