<?php

namespace Simo\Services\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\App;
use Mpdf\Mpdf;
use Simo\Services\Models\Service;
use Simo\Services\Repositories\ServiceRepository;

class GenerateCataloguesCommand extends Command
{
    protected $signature = 'simo:catalogues-pdf';

    protected $description = 'Generate one PDF catalogue per service pillar (Arabic, A4) with full PDF metadata, from the real service data. Each service is shown as a MODEL (photo + design description), with no prices — price is on request only.';

    /**
     * Model photo per service code, from the existing package image assets.
     * A service with its own image uses it; otherwise this map applies;
     * anything unmapped falls back to the pillar image.
     */
    protected const MODEL_IMAGES = [
        'ELEC-DIAG' => 'products/tool-2.jpg',
        'ELEC-PANNE' => 'products/tool-1.jpg',
        'ELEC-PRISE' => 'products/switch-1.jpg',
        'ELEC-POINT' => 'products/switch-2.jpg',
        'ELEC-SPOT' => 'products/lighting-1.jpg',
        'ELEC-LUSTRE' => 'products/chandelier-1.jpg',
        'ELEC-RUBAN' => 'products/lighting-2.jpg',
        'ELEC-TABLEAU-ORG' => 'products/tool-3.jpg',
        'ELEC-TABLEAU-NEUF' => 'products/tool-4.jpg',
        'ELEC-DIFF' => 'products/switch-3.jpg',
        'ELEC-DOMOT' => 'products/switch-4.jpg',
        'MDF-TV' => 'products/mdf-1.jpg',
        'MDF-HAB' => 'products/mdf-2.jpg',
        'MDF-PLACARD' => 'products/mdf-3.jpg',
        'MDF-DRESSING' => 'products/mdf-4.jpg',
        'MDF-BIBLIO' => 'products/mdf-2.jpg',
        'MDF-ENTREE' => 'products/mdf-3.jpg',
        'MDF-BUREAU' => 'products/mdf-4.jpg',
        'MDF-TABLE' => 'products/mdf-1.jpg',
        'MDF-REPAR' => 'products/mdf-2.jpg',
        'PACK-ESSENTIEL' => 'salon.jpg',
        'PACK-CONFORT' => 'realisation-salon-2026-12-04.jpg',
        'PACK-PREMIUM' => 'design.jpg',
        'CLIM-INSTALL' => 'products/ac-1.jpg',
        'CLIM-ENTRET' => 'products/ac-2.jpg',
        'CLIM-DEPANN' => 'products/ac-3.jpg',
        'IND-INSTALL' => 'products/tool-1.jpg',
        'IND-TABLEAU' => 'products/tool-3.jpg',
        'IND-CABLAGE' => 'products/tool-2.jpg',
        'MAINT-CONTRAT' => 'products/tool-4.jpg',
        'MAINT-PREVENT' => 'products/tool-2.jpg',
        'MAINT-URGENT' => 'products/tool-1.jpg',
        'PISC-CONSTR' => 'piscines.jpg',
        'PISC-NETTOY' => 'products/pump-2.jpg',
        'PISC-POMPE' => 'products/pump-1.jpg',
        'PUITS-REPAR' => 'products/pump-3.jpg',
        'PUITS-POMPE' => 'products/pump-4.jpg',
    ];

    public function __construct(
        protected ServiceRepository $serviceRepository
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        App::setLocale('ar');

        $outputDir = __DIR__.'/../Resources/assets/catalogues';

        if (! is_dir($outputDir)) {
            mkdir($outputDir, 0755, true);
        }

        foreach (Service::CATEGORIES as $pillar => $label) {
            $services = $this->serviceRepository->getActiveByCategory($pillar);

            if ($services->isEmpty()) {
                $this->warn("Pillar {$pillar} has no active services, skipped.");

                continue;
            }

            $name = trans('simo-services::app.shop.categories.'.$pillar);
            // The longer category description (price-free) — the hub
            // descriptions carry a price figure (salon packs), which must
            // not appear in the catalogues.
            $description = trans('simo-services::app.shop.categories.'.$pillar.'-desc');
            $metaTitle = trans('simo-services::app.shop.catalogues.meta-title', ['name' => $name]);
            $metaDescription = trans('simo-services::app.shop.catalogues.meta-description', ['name' => $name]);
            $keywords = collect($services)->map(fn ($service) => $service->nameFor('ar'))->implode(', ');

            $html = view('simo-services::shop.catalogues.pdf', [
                'pillar' => $pillar,
                'name' => $name,
                'description' => $description,
                'models' => $services->map(fn ($service) => [
                    'service' => $service,
                    'imagePath' => $this->modelImagePath($service),
                ]),
                // The salon cover is the real finished job (2026-12-04 photo).
                'imagePath' => $pillar === 'salon'
                    ? __DIR__.'/../Resources/assets/images/realisation-salon-2026-12-04.jpg'
                    : __DIR__.'/../Resources/assets/images/'.$pillar.'.jpg',
            ])->render();

            $mpdf = new Mpdf([
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans',
                'margin_top' => 14,
                'margin_bottom' => 16,
                'margin_left' => 14,
                'margin_right' => 14,
            ]);

            $mpdf->SetDirectionality('rtl');
            $mpdf->SetTitle($metaTitle);
            $mpdf->SetAuthor('DarLux');
            $mpdf->SetSubject($metaDescription);
            $mpdf->SetKeywords($name.', '.$keywords.', Casablanca, الدار البيضاء');
            $mpdf->SetHTMLFooter('<div style="text-align: center; font-size: 9pt; color: #888888;">squidlux.com — {PAGENO}/{nbpg}</div>');
            $mpdf->WriteHTML($html);

            $path = $outputDir.'/catalogue-'.$pillar.'.pdf';

            $mpdf->Output($path, 'F');

            $this->info("Catalogue {$pillar} written (".number_format(filesize($path)).' bytes, '.$services->count().' services).');
        }

        $this->info('Catalogues ready in Resources/assets/catalogues. Publish them with simo:services-install.');

        return self::SUCCESS;
    }

    /**
     * Local photo for a service model: its own image, then the per-model
     * map, then the pillar image.
     */
    protected function modelImagePath(Service $service): string
    {
        $base = __DIR__.'/../Resources/assets/images/';

        if ($service->image) {
            return $base.$service->image;
        }

        if (isset(self::MODEL_IMAGES[$service->code])) {
            return $base.self::MODEL_IMAGES[$service->code];
        }

        return $base.$service->category.'.jpg';
    }
}
