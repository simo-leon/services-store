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
                'imagePath' => __DIR__.'/../Resources/assets/images/'.$pillar.'.jpg',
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
            $mpdf->SetAuthor('Squidlux');
            $mpdf->SetSubject($metaDescription);
            $mpdf->SetKeywords($name.', '.$keywords.', Casablanca, الدار البيضاء');
            $mpdf->SetHTMLFooter('<div style="text-align: center; font-size: 9pt; color: #888888;">'.(parse_url((string) config('app.url'), PHP_URL_HOST) ?: 'squidlux.com').' — {PAGENO}/{nbpg}</div>');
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

        if (isset(Service::IMAGE_MAP[$service->code])) {
            return $base.Service::IMAGE_MAP[$service->code];
        }

        return $base.$service->category.'.jpg';
    }
}
