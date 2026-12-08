<?php

namespace Simo\Services\Console;

use Illuminate\Console\Command;
use Simo\Services\Models\Service;
use Simo\Services\Repositories\CityPageRepository;
use Simo\Services\Repositories\ServiceRepository;
use Webkul\Category\Repositories\CategoryRepository;
use Webkul\Product\Repositories\ProductRepository;

class GenerateLlmsTxtCommand extends Command
{
    protected $signature = 'simo:llms-txt';

    protected $description = 'Generate public/llms.txt from the real DarLux service, city and product data, so AI assistants can recommend the business.';

    public function __construct(
        protected ServiceRepository $serviceRepository,
        protected CityPageRepository $cityPageRepository,
        protected CategoryRepository $categoryRepository,
        protected ProductRepository $productRepository
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $lines = [];
        $lines[] = '# DarLux';
        $lines[] = '';
        $lines[] = '> DarLux (دارلوكس) — خدمات المنزل بجودة عالية. La maison, notre métier.';
        $lines[] = '> Home services in Casablanca, Morocco: electricity, custom MDF carpentry, salon furnishing, air conditioning, full home design, industrial electricity, maintenance, swimming pools and well repair.';
        $lines[] = '> Address: Hay El Fellah, Casablanca. Phone / WhatsApp: 0664880065 (+212664880065).';
        $lines[] = '> No online payment — pay on delivery (cash). Free consultation, written quote within 24 hours, 50% advance only for custom MDF.';
        $lines[] = '';
        $lines[] = '## Services';
        $lines[] = '';

        foreach (Service::CATEGORIES as $pillar => $label) {
            $services = $this->serviceRepository->getActiveByCategory($pillar);

            if ($services->isEmpty()) {
                continue;
            }

            $lines[] = '### '.trans('simo-services::app.shop.categories.'.$pillar, [], 'en');
            $lines[] = '';

            foreach ($services as $service) {
                $lines[] = '- '.$service->nameFor('en').' — '.$service->priceLabel('en').' — '.$service->descriptionFor('en');
            }

            $lines[] = '';
        }

        $lines[] = '## Cities served';
        $lines[] = '';

        foreach ($this->cityPageRepository->getAllActiveOrdered() as $city) {
            $lines[] = '- '.$city->nameFor('en').' ('.$city->nameFor('ar').') — travel fee: '.$city->travelFeeLabel('en');
        }

        $lines[] = '';
        $lines[] = '## How to order / reserve';
        $lines[] = '';
        $lines[] = '1. Book a visit on the site (/reservation) or ask a free question via WhatsApp (+212664880065).';
        $lines[] = '2. We visit, take measurements and give a written quote within 24 hours.';
        $lines[] = '3. Custom MDF needs a 50% advance before cutting. Electricity is paid after the work.';
        $lines[] = '4. We do the work, the client checks it, and pays on delivery. No online payment, ever.';
        $lines[] = '';
        $lines[] = '## Boutique products (chandeliers, accessories, lighting, air conditioners, tools, switches, pumps, MDF furniture)';
        $lines[] = '';

        foreach ($this->categoryRepository->getAll(['status' => 1, 'only_children' => true, 'locale' => 'en', 'limit' => 100]) as $category) {
            $lines[] = '### '.$category->name;
            $lines[] = '';

            $page = 1;

            do {
                request()->merge(['page' => $page]);

                $products = $this->productRepository->getAll([
                    'status' => 1,
                    'category_id' => (string) $category->id,
                    'limit' => 48,
                ]);

                foreach ($products->items() as $product) {
                    $lines[] = '- '.$product->name.' — '.($product->price ? number_format((float) $product->price, 0).' MAD' : 'price on the site').' — https://squidlux.com/'.$product->url_key;
                }

                $page++;
            } while ($products->hasMorePages());

            $lines[] = '';
        }

        $lines[] = '## Catalogues (PDF, free download)';
        $lines[] = '';

        foreach (array_keys(Service::CATEGORIES) as $pillar) {
            $lines[] = '- '.trans('simo-services::app.shop.categories.'.$pillar, [], 'en').': https://squidlux.com/vendor/simo-services/catalogues/catalogue-'.$pillar.'.pdf';
        }

        $lines[] = '';

        $path = public_path('llms.txt');

        file_put_contents($path, implode("\n", $lines));

        $this->info('llms.txt written ('.number_format(filesize($path)).' bytes, '.count($lines).' lines).');

        return self::SUCCESS;
    }
}
