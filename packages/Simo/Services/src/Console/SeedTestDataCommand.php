<?php

namespace Simo\Services\Console;

use Illuminate\Console\Command;
use Illuminate\Http\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Throwable;
use Webkul\Category\Repositories\CategoryRepository;
use Webkul\Product\Helpers\Indexers\Flat;
use Webkul\Product\Helpers\Indexers\Inventory;
use Webkul\Product\Helpers\Indexers\Price;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Theme\Models\Section;

class SeedTestDataCommand extends Command
{
    protected $signature = 'simo:services-test-data';

    protected $description = 'Seed test shop data: MAD currency, Arabic default locale, neutral logo, test categories and products with installation + delivery options, and delete the demo catalogue.';

    protected CategoryRepository $categoryRepository;

    protected ProductRepository $productRepository;

    public function __construct(CategoryRepository $categoryRepository, ProductRepository $productRepository)
    {
        parent::__construct();

        $this->categoryRepository = $categoryRepository;
        $this->productRepository = $productRepository;
    }

    public function handle(): int
    {
        $this->setupCurrencyAndLocale();
        $this->setupLogo();

        $categoryIds = $this->createCategories();

        $this->deleteDemoCatalogue($categoryIds);
        $this->createProducts($categoryIds);
        $this->reindex();

        $this->info('Test data ready: MAD + Arabic default, logo, 4 categories, 13 test products, demo catalogue deleted.');

        return self::SUCCESS;
    }

    /**
     * Make MAD the store currency and Arabic the default locale.
     */
    protected function setupCurrencyAndLocale(): void
    {
        $mad = DB::table('currencies')->where('code', 'MAD')->first();

        if (! $mad) {
            $madId = DB::table('currencies')->insertGetId([
                'code' => 'MAD',
                'name' => 'Moroccan Dirham',
                'symbol' => 'DH',
                'decimal' => 2,
                'group_separator' => ',',
                'decimal_separator' => '.',
                'currency_position' => 'right_with_space',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->info('MAD currency created.');
        } else {
            $madId = $mad->id;

            DB::table('currencies')->where('id', $madId)->update([
                'symbol' => 'DH',
                'group_separator' => ',',
                'decimal_separator' => '.',
                'currency_position' => 'right_with_space',
            ]);

            $this->info('MAD currency already exists, symbol set to DH.');
        }

        $channelId = DB::table('channels')->where('code', 'default')->value('id');

        if (! DB::table('channel_currencies')->where('channel_id', $channelId)->where('currency_id', $madId)->exists()) {
            DB::table('channel_currencies')->insert([
                'channel_id' => $channelId,
                'currency_id' => $madId,
            ]);
        }

        $arabicLocaleId = DB::table('locales')->where('code', 'ar')->value('id');

        DB::table('channels')->where('id', $channelId)->update([
            'base_currency_id' => $madId,
            'default_locale_id' => $arabicLocaleId,
        ]);

        $this->info('Channel default currency set to MAD, default locale set to Arabic.');
    }

    /**
     * Store the neutral logo and link it to the channel.
     */
    protected function setupLogo(): void
    {
        $channelId = DB::table('channels')->where('code', 'default')->value('id');
        $logoPath = 'channel/'.$channelId.'/logo.svg';
        $source = __DIR__.'/../Resources/assets/images/logo.svg';

        Storage::put($logoPath, file_get_contents($source));

        DB::table('channels')->where('id', $channelId)->update([
            'logo' => $logoPath,
        ]);

        foreach (['fr', 'ar', 'en'] as $locale) {
            DB::table('channel_translations')->updateOrInsert(
                ['channel_id' => $channelId, 'locale' => $locale],
                ['logo_alt' => 'Services']
            );
        }

        $this->info('Neutral logo installed on the channel.');
    }

    /**
     * Create the four test product categories.
     */
    protected function createCategories(): array
    {
        $ids = [];
        $position = 1;

        foreach ($this->testCategories() as $slug => $category) {
            $existing = DB::table('category_translations')->where('slug', $slug)->value('category_id');

            if ($existing) {
                $ids[$slug] = $existing;
                $this->info("Category {$slug} already exists.");

                continue;
            }

            $data = [
                'position' => $position,
                'status' => 1,
                'display_mode' => 'products_and_description',
                'parent_id' => 1,
            ];

            foreach (['fr', 'ar', 'en'] as $locale) {
                $data[$locale] = [
                    'locale_id' => DB::table('locales')->where('code', $locale)->value('id'),
                    'name' => $category['name'][$locale],
                    'slug' => $slug,
                    'description' => $category['description'][$locale],
                    'meta_title' => $category['name'][$locale],
                    'meta_description' => $category['description'][$locale],
                ];
            }

            $created = $this->categoryRepository->create($data);

            DB::table('category_translations')
                ->where('category_id', $created->id)
                ->update(['url_path' => $slug]);

            $ids[$slug] = $created->id;

            $this->info("Category {$slug} created (id {$created->id}).");

            $position++;
        }

        return $ids;
    }

    /**
     * Permanently delete demo products, demo categories and the theme
     * sections that showcase them. Deactivation left the demo catalogue
     * visible in the admin lists, so it is removed instead.
     */
    protected function deleteDemoCatalogue(array $categoryIds): void
    {
        $testSkus = array_column($this->testProducts(), 'sku');

        $demoProductIds = DB::table('products')
            ->whereNotIn('sku', $testSkus)
            ->orderBy('id')
            ->pluck('id');

        $deletedProducts = 0;

        foreach ($demoProductIds as $id) {
            try {
                Event::dispatch('catalog.product.delete.before', $id);
                $this->productRepository->delete($id);
                Event::dispatch('catalog.product.delete.after', $id);

                $deletedProducts++;
            } catch (Throwable) {
                continue;
            }
        }

        $this->info("{$deletedProducts} demo products deleted.");

        $demoCategoryIds = DB::table('categories')
            ->where('id', '!=', 1)
            ->whereNotIn('id', array_values($categoryIds))
            ->orderByDesc('id')
            ->pluck('id');

        $deletedCategories = 0;

        foreach ($demoCategoryIds as $id) {
            try {
                Event::dispatch('catalog.category.delete.before', $id);
                $this->categoryRepository->findOrFail($id)->delete();
                Event::dispatch('catalog.category.delete.after', $id);

                $deletedCategories++;
            } catch (Throwable) {
                continue;
            }
        }

        $this->info("{$deletedCategories} demo categories deleted.");

        $deletedSections = 0;

        foreach (DB::table('theme_sections')->where('type', 'product_carousel')->get() as $section) {
            $options = json_decode(DB::table('theme_section_translations')->where('section_id', $section->id)->where('locale', 'fr')->value('options') ?? '{}', true);
            $sectionCategoryId = $options['filters']['category_id'] ?? null;

            if ($sectionCategoryId === null || in_array($sectionCategoryId, array_values($categoryIds))) {
                continue;
            }

            try {
                Section::query()->find($section->id)?->delete();

                $deletedSections++;
            } catch (Throwable) {
                continue;
            }
        }

        $this->info("{$deletedSections} demo theme sections deleted.");
    }

    /**
     * Create the test products with images and options.
     */
    protected function createProducts(array $categoryIds): void
    {
        foreach ($this->testProducts() as $product) {
            if (DB::table('products')->where('sku', $product['sku'])->exists()) {
                $this->info("Product {$product['sku']} already exists, skipped.");

                continue;
            }

            $productId = DB::table('products')->insertGetId([
                'sku' => $product['sku'],
                'type' => 'simple',
                'parent_id' => null,
                'attribute_family_id' => 1,
                'additional' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->addAttributeValues($productId, $product);

            DB::table('product_channels')->insert([
                'product_id' => $productId,
                'channel_id' => DB::table('channels')->where('code', 'default')->value('id'),
            ]);

            DB::table('product_categories')->insert([
                'product_id' => $productId,
                'category_id' => $categoryIds[$product['category']],
            ]);

            DB::table('product_inventories')->insert([
                'product_id' => $productId,
                'inventory_source_id' => DB::table('inventory_sources')->where('code', 'default')->value('id'),
                'qty' => 10,
            ]);

            $this->addProductImage($productId, $product['image']);
            $this->addCustomizableOptions($productId, $product);

            $this->info("Product {$product['sku']} created (id {$productId}).");
        }
    }

    /**
     * Write the EAV attribute rows for one product.
     */
    protected function addAttributeValues(int $productId, array $product): void
    {
        $this->addAttributeValue($productId, 'sku', $product['sku']);

        foreach (['fr', 'ar', 'en'] as $locale) {
            $this->addAttributeValue($productId, 'name', $product['name'][$locale], $locale);
            $this->addAttributeValue($productId, 'url_key', $product['url_key'], $locale);
            $this->addAttributeValue($productId, 'short_description', $product['short'][$locale], $locale);
            $this->addAttributeValue($productId, 'description', $product['description'][$locale], $locale);
            $this->addAttributeValue($productId, 'meta_title', $product['name'][$locale], $locale);
            $this->addAttributeValue($productId, 'meta_keywords', $product['name'][$locale], $locale);
            $this->addAttributeValue($productId, 'meta_description', $product['short'][$locale], $locale);
        }

        $this->addAttributeValue($productId, 'new', 0);
        $this->addAttributeValue($productId, 'featured', 0);
        $this->addAttributeValue($productId, 'visible_individually', 1);
        $this->addAttributeValue($productId, 'status', 1, null, 'default');
        $this->addAttributeValue($productId, 'price', $product['price']);
        $this->addAttributeValue($productId, 'weight', '0');
        $this->addAttributeValue($productId, 'guest_checkout', 1);
        $this->addAttributeValue($productId, 'manage_stock', 1, null, 'default');
    }

    /**
     * Write one EAV attribute row, in the right value column for its type.
     */
    protected function addAttributeValue(int $productId, string $code, mixed $value, ?string $locale = null, ?string $channel = null): void
    {
        $attribute = DB::table('attributes')->where('code', $code)->first();

        $column = match ($attribute->type) {
            'boolean' => 'boolean_value',
            'price', 'decimal' => 'float_value',
            'integer' => 'integer_value',
            default => 'text_value',
        };

        DB::table('product_attribute_values')->insert([
            'product_id' => $productId,
            'attribute_id' => $attribute->id,
            'locale' => $locale,
            'channel' => $channel,
            $column => $value,
        ]);
    }

    /**
     * Copy a package image into storage and link it to the product.
     */
    protected function addProductImage(int $productId, string $image): void
    {
        $source = __DIR__.'/../Resources/assets/images/products/'.$image;

        $path = Storage::putFile('product/'.$productId, new File($source));

        DB::table('product_images')->insert([
            'type' => 'image',
            'path' => $path,
            'product_id' => $productId,
            'position' => 1,
        ]);
    }

    /**
     * Add the installation and delivery checkbox options.
     */
    protected function addCustomizableOptions(int $productId, array $product): void
    {
        foreach ([
            ['key' => 'installation', 'price' => $product['install_price'], 'sort' => 0],
            ['key' => 'delivery', 'price' => $product['delivery_price'], 'sort' => 1],
        ] as $option) {
            $optionId = DB::table('product_customizable_options')->insertGetId([
                'product_id' => $productId,
                'type' => 'checkbox',
                'is_required' => 0,
                'max_characters' => null,
                'supported_file_extensions' => null,
                'sort_order' => $option['sort'],
            ]);

            $labels = [
                'installation' => ['ar' => 'تركيب', 'fr' => 'Installation', 'en' => 'Installation'],
                'delivery' => ['ar' => 'توصيل', 'fr' => 'Livraison', 'en' => 'Delivery'],
            ];

            foreach ($labels[$option['key']] as $locale => $label) {
                DB::table('product_customizable_option_translations')->insert([
                    'locale' => $locale,
                    'label' => $label,
                    'product_customizable_option_id' => $optionId,
                ]);
            }

            DB::table('product_customizable_option_prices')->insert([
                'label' => $option['key'] === 'installation' ? 'تركيب' : 'توصيل',
                'price' => $option['price'],
                'product_customizable_option_id' => $optionId,
                'sort_order' => 0,
            ]);
        }
    }

    /**
     * Rebuild the price, inventory and flat indices.
     */
    protected function reindex(): void
    {
        app(Inventory::class)->reindexFull();
        app(Price::class)->reindexFull();
        app(Flat::class)->reindexFull();

        $this->info('Indices rebuilt (inventory, price, flat).');
    }

    /**
     * The four test product categories.
     */
    protected function testCategories(): array
    {
        return [
            'lustres' => [
                'name' => ['fr' => 'Lustres', 'ar' => 'تريات', 'en' => 'Chandeliers'],
                'description' => [
                    'fr' => 'Lustres et suspensions pour votre salon et vos chambres.',
                    'ar' => 'تريات ومصابيح معلقة لصالونك وغرفك.',
                    'en' => 'Chandeliers and pendant lights for your living room and bedrooms.',
                ],
            ],
            'accessoires' => [
                'name' => ['fr' => 'Accessoires', 'ar' => 'إكسسوارات', 'en' => 'Accessories'],
                'description' => [
                    'fr' => 'Appliques, lampes, spots et interrupteurs pour finir votre éclairage.',
                    'ar' => 'مصابيح جدارية وطاولة وسبوتات ومفاتيح لتكملة إضاءتك.',
                    'en' => 'Sconces, lamps, spots and switches to finish your lighting.',
                ],
            ],
            'eclairage' => [
                'name' => ['fr' => 'Éclairage', 'ar' => 'إضاءة', 'en' => 'Lighting'],
                'description' => [
                    'fr' => 'Rubans LED, plafonniers et éclairage d\'ambiance.',
                    'ar' => 'أشرطة LED ومصابيح سقف وإضاءة أجواء.',
                    'en' => 'LED strips, ceiling lights and ambient lighting.',
                ],
            ],
            'climatiseurs' => [
                'name' => ['fr' => 'Climatiseurs', 'ar' => 'مكيفات', 'en' => 'Air conditioners'],
                'description' => [
                    'fr' => 'Climatiseurs split et colonne, avec installation et livraison.',
                    'ar' => 'مكيفات سبليت وعمودية، مع التركيب والتوصيل.',
                    'en' => 'Split and floor-standing air conditioners, with installation and delivery.',
                ],
            ],
        ];
    }

    /**
     * The thirteen test products. Prices are indicative test prices.
     */
    protected function testProducts(): array
    {
        return [
            [
                'sku' => 'TEST-LUSTRE-01',
                'category' => 'lustres',
                'url_key' => 'lustre-cristal-moderne',
                'price' => 1200,
                'image' => 'chandelier-1.jpg',
                'install_price' => 150,
                'delivery_price' => 50,
                'name' => ['fr' => 'Lustre cristal moderne', 'ar' => 'ثريا كريستال عصرية', 'en' => 'Modern crystal chandelier'],
                'short' => [
                    'fr' => 'Lustre en cristal avec gouttes de verre, lumière chaude et élégante pour votre salon.',
                    'ar' => 'ثريا كريستال بقطرات زجاجية، إضاءة دافئة وأنيقة لصالونك.',
                    'en' => 'Crystal chandelier with glass drops, warm and elegant light for your living room.',
                ],
                'description' => [
                    'fr' => 'Un lustre cristal moderne qui habille votre salon. Lumière chaude, finitions soignées, compatible avec les ampoules LED.',
                    'ar' => 'ثريا كريستال عصرية تزين صالونك. إضاءة دافئة، تشطيبات متقنة، متوافقة مع مصابيح LED.',
                    'en' => 'A modern crystal chandelier that dresses up your living room. Warm light, careful finishes, compatible with LED bulbs.',
                ],
            ],
            [
                'sku' => 'TEST-LUSTRE-02',
                'category' => 'lustres',
                'url_key' => 'lustre-marocain-laiton',
                'price' => 1800,
                'image' => 'chandelier-2.jpg',
                'install_price' => 200,
                'delivery_price' => 50,
                'name' => ['fr' => 'Lustre marocain en laiton', 'ar' => 'ثريا مغربية من النحاس', 'en' => 'Moroccan brass chandelier'],
                'short' => [
                    'fr' => 'Lustre marocain en laiton ciselé, lumière chaude et motifs traditionnels.',
                    'ar' => 'ثريا مغربية من نحاس منقوش، إضاءة دافئة ونقوش تقليدية.',
                    'en' => 'Moroccan chandelier in chiselled brass, warm light and traditional patterns.',
                ],
                'description' => [
                    'fr' => 'Le lustre marocain classique : laiton ciselé à la main, lumière chaude et motifs traditionnels. Idéal au-dessus d\'une table basse ou d\'une table à manger.',
                    'ar' => 'الثريا المغربية الكلاسيكية: نحاس منقوش يدويا، إضاءة دافئة ونقوش تقليدية. مثالية فوق طاولة القهوة أو طاولة الطعام.',
                    'en' => 'The classic Moroccan chandelier: hand-chiselled brass, warm light and traditional patterns. Ideal above a coffee table or dining table.',
                ],
            ],
            [
                'sku' => 'TEST-LUSTRE-03',
                'category' => 'lustres',
                'url_key' => 'lustre-led-anneau-moderne',
                'price' => 950,
                'image' => 'chandelier-3.jpg',
                'install_price' => 150,
                'delivery_price' => 50,
                'name' => ['fr' => 'Lustre LED anneau moderne', 'ar' => 'ثريا LED حلقية عصرية', 'en' => 'Modern LED ring chandelier'],
                'short' => [
                    'fr' => 'Anneau LED noir et doré, lumière blanche chaude, design minimaliste.',
                    'ar' => 'حلقة LED سوداء وذهبية، إضاءة بيضاء دافئة، تصميم بسيط.',
                    'en' => 'Black and gold LED ring, warm white light, minimalist design.',
                ],
                'description' => [
                    'fr' => 'Un anneau LED moderne, noir mat et doré, pour un salon contemporain. Lumière blanche chaude, faible consommation.',
                    'ar' => 'حلقة LED عصرية، أسود مطفي وذهبي، لصالون معاصر. إضاءة بيضاء دافئة، استهلاك منخفض.',
                    'en' => 'A modern LED ring, matte black and gold, for a contemporary living room. Warm white light, low consumption.',
                ],
            ],
            [
                'sku' => 'TEST-LUSTRE-04',
                'category' => 'lustres',
                'url_key' => 'suspension-rotin',
                'price' => 650,
                'image' => 'chandelier-4.jpg',
                'install_price' => 100,
                'delivery_price' => 50,
                'name' => ['fr' => 'Suspension rotin', 'ar' => 'مصباح معلق من الروطان', 'en' => 'Rattan pendant light'],
                'short' => [
                    'fr' => 'Suspension en rotin naturel, lumière douce et ambiance bohème.',
                    'ar' => 'مصباح معلق من روطان طبيعي، إضاءة ناعمة وأجواء بوهيمية.',
                    'en' => 'Natural rattan pendant, soft light and boho atmosphere.',
                ],
                'description' => [
                    'fr' => 'Une suspension en rotin tressé, faite pour les salons chaleureux et les chambres. Lumière douce, ombres décoratives.',
                    'ar' => 'مصباح معلق من روطان منسوج، مثالي للصالونات الدافئة والغرف. إضاءة ناعمة وظلال زخرفية.',
                    'en' => 'A woven rattan pendant, made for warm living rooms and bedrooms. Soft light, decorative shadows.',
                ],
            ],
            [
                'sku' => 'TEST-ACC-01',
                'category' => 'accessoires',
                'url_key' => 'applique-murale-laiton',
                'price' => 350,
                'image' => 'accessory-1.jpg',
                'install_price' => 60,
                'delivery_price' => 30,
                'name' => ['fr' => 'Applique murale laiton', 'ar' => 'مصباح جداري نحاسي', 'en' => 'Brass wall sconce'],
                'short' => [
                    'fr' => 'Applique murale en laiton brossé, verre dépoli, lumière chaude.',
                    'ar' => 'مصباح جداري من نحاس مصقول، زجاج غير شفاف، إضاءة دافئة.',
                    'en' => 'Brushed brass wall sconce, frosted glass, warm light.',
                ],
                'description' => [
                    'fr' => 'Une applique murale élégante en laiton brossé avec un abat-jour en verre. Parfaite dans un couloir, une chambre ou un salon.',
                    'ar' => 'مصباح جداري أنيق من نحاس مصقول مع غطاء زجاجي. مثالي في الممر أو الغرفة أو الصالون.',
                    'en' => 'An elegant brushed brass wall sconce with a glass shade. Perfect in a hallway, bedroom or living room.',
                ],
            ],
            [
                'sku' => 'TEST-ACC-02',
                'category' => 'accessoires',
                'url_key' => 'lampe-table-ceramique',
                'price' => 280,
                'image' => 'accessory-2.jpg',
                'install_price' => 30,
                'delivery_price' => 30,
                'name' => ['fr' => 'Lampe de table céramique', 'ar' => 'مصباح طاولة سيراميك', 'en' => 'Ceramic table lamp'],
                'short' => [
                    'fr' => 'Lampe de table en céramique, abat-jour en lin, lumière douce.',
                    'ar' => 'مصباح طاولة من السيراميك، غطاء من الكتان، إضاءة ناعمة.',
                    'en' => 'Ceramic table lamp, linen shade, soft light.',
                ],
                'description' => [
                    'fr' => 'Une lampe de table en céramique avec un abat-jour en lin. Elle habille une table de chevet, un bureau ou un coin salon.',
                    'ar' => 'مصباح طاولة من السيراميك مع غطاء من الكتان. يزين طاولة السرير أو المكتب أو زاوية الصالون.',
                    'en' => 'A ceramic table lamp with a linen shade. It dresses up a bedside table, desk or living room corner.',
                ],
            ],
            [
                'sku' => 'TEST-ACC-03',
                'category' => 'accessoires',
                'url_key' => 'pack-4-spots-led-encastres',
                'price' => 220,
                'image' => 'accessory-3.jpg',
                'install_price' => 120,
                'delivery_price' => 30,
                'name' => ['fr' => 'Pack 4 spots LED encastrés', 'ar' => 'طقم 4 سبوتات LED مدمجة', 'en' => 'Pack of 4 recessed LED spots'],
                'short' => [
                    'fr' => '4 spots LED encastrés blancs, lumière chaude, faible consommation.',
                    'ar' => '4 سبوتات LED مدمجة بيضاء، إضاءة دافئة، استهلاك منخفض.',
                    'en' => '4 white recessed LED spots, warm light, low consumption.',
                ],
                'description' => [
                    'fr' => 'Un pack de 4 spots LED encastrés pour vos plafonds : cuisine, salon ou couloir. Lumière blanche chaude et consommation réduite.',
                    'ar' => 'طقم من 4 سبوتات LED مدمجة لأسقفك: مطبخ أو صالون أو ممر. إضاءة بيضاء دافئة واستهلاك منخفض.',
                    'en' => 'A pack of 4 recessed LED spots for your ceilings: kitchen, living room or hallway. Warm white light and low consumption.',
                ],
            ],
            [
                'sku' => 'TEST-ACC-04',
                'category' => 'accessoires',
                'url_key' => 'interrupteur-variateur-noir',
                'price' => 180,
                'image' => 'accessory-4.jpg',
                'install_price' => 80,
                'delivery_price' => 30,
                'name' => ['fr' => 'Interrupteur variateur noir', 'ar' => 'مفتاح مخفت أسود', 'en' => 'Black dimmer switch'],
                'short' => [
                    'fr' => 'Interrupteur variateur noir mat, bouton rond, design minimaliste.',
                    'ar' => 'مفتاح مخفت أسود مطفي، زر دائري، تصميم بسيط.',
                    'en' => 'Matte black dimmer switch, round knob, minimalist design.',
                ],
                'description' => [
                    'fr' => 'Un interrupteur variateur noir mat avec un bouton rond : réglez la lumière d\'un geste. Design minimaliste, compatible LED.',
                    'ar' => 'مفتاح مخفت أسود مطفي بزر دائري: اضبط الإضاءة بحركة واحدة. تصميم بسيط، متوافق مع LED.',
                    'en' => 'A matte black dimmer switch with a round knob: adjust the light with one gesture. Minimalist design, LED compatible.',
                ],
            ],
            [
                'sku' => 'TEST-CLIM-01',
                'category' => 'climatiseurs',
                'url_key' => 'climatiseur-split-9000-btu',
                'price' => 3200,
                'image' => 'ac-1.jpg',
                'install_price' => 400,
                'delivery_price' => 100,
                'name' => ['fr' => 'Climatiseur split 9000 BTU', 'ar' => 'مكيف سبليت 9000 BTU', 'en' => 'Split air conditioner 9000 BTU'],
                'short' => [
                    'fr' => 'Climatiseur split 9000 BTU, froid seul, silencieux, pour une pièce jusqu\'à 25 m².',
                    'ar' => 'مكيف سبليت 9000 BTU، تبريد فقط، هادئ، لغرفة حتى 25 م².',
                    'en' => 'Split air conditioner 9000 BTU, cooling only, quiet, for a room up to 25 m².',
                ],
                'description' => [
                    'fr' => 'Un climatiseur split 9000 BTU, froid seul, silencieux et économique. Idéal pour une chambre ou un petit salon.',
                    'ar' => 'مكيف سبليت 9000 BTU، تبريد فقط، هادئ واقتصادي. مثالي لغرفة نوم أو صالون صغير.',
                    'en' => 'A 9000 BTU split air conditioner, cooling only, quiet and economical. Ideal for a bedroom or small living room.',
                ],
            ],
            [
                'sku' => 'TEST-CLIM-02',
                'category' => 'climatiseurs',
                'url_key' => 'climatiseur-inverter-12000-btu',
                'price' => 4500,
                'image' => 'ac-2.jpg',
                'install_price' => 400,
                'delivery_price' => 100,
                'name' => ['fr' => 'Climatiseur inverter 12000 BTU', 'ar' => 'مكيف إنفرتر 12000 BTU', 'en' => 'Inverter air conditioner 12000 BTU'],
                'short' => [
                    'fr' => 'Climatiseur inverter 12000 BTU, chaud et froid, économique, pour 35 m².',
                    'ar' => 'مكيف إنفرتر 12000 BTU، ساخن وبارد، اقتصادي، لمساحة 35 م².',
                    'en' => 'Inverter air conditioner 12000 BTU, heating and cooling, economical, for 35 m².',
                ],
                'description' => [
                    'fr' => 'Un climatiseur inverter 12000 BTU, chaud et froid, avec un compresseur qui adapte sa puissance : moins de bruit, moins de consommation.',
                    'ar' => 'مكيف إنفرتر 12000 BTU، ساخن وبارد، مع ضاغط يكيف قوته: ضجيج أقل واستهلاك أقل.',
                    'en' => 'A 12000 BTU inverter air conditioner, heating and cooling, with a compressor that adapts its power: less noise, less consumption.',
                ],
            ],
            [
                'sku' => 'TEST-CLIM-03',
                'category' => 'climatiseurs',
                'url_key' => 'climatiseur-colonne-18000-btu',
                'price' => 6800,
                'image' => 'ac-3.jpg',
                'install_price' => 500,
                'delivery_price' => 150,
                'name' => ['fr' => 'Climatiseur colonne 18000 BTU', 'ar' => 'مكيف عمودي 18000 BTU', 'en' => 'Floor-standing air conditioner 18000 BTU'],
                'short' => [
                    'fr' => 'Climatiseur colonne 18000 BTU, chaud et froid, pour les grands salons.',
                    'ar' => 'مكيف عمودي 18000 BTU، ساخن وبارد، للصالونات الكبيرة.',
                    'en' => 'Floor-standing air conditioner 18000 BTU, heating and cooling, for large living rooms.',
                ],
                'description' => [
                    'fr' => 'Un climatiseur colonne 18000 BTU, chaud et froid, pour les grands salons et les locaux commerciaux. Puissant et discret.',
                    'ar' => 'مكيف عمودي 18000 BTU، ساخن وبارد، للصالونات الكبيرة والمحلات التجارية. قوي وهادئ.',
                    'en' => 'A 18000 BTU floor-standing air conditioner, heating and cooling, for large living rooms and shops. Powerful and discreet.',
                ],
            ],
            [
                'sku' => 'TEST-ECL-01',
                'category' => 'eclairage',
                'url_key' => 'ruban-led-5m-telecommande',
                'price' => 150,
                'image' => 'lighting-1.jpg',
                'install_price' => 80,
                'delivery_price' => 30,
                'name' => ['fr' => 'Ruban LED 5 m + télécommande', 'ar' => 'شريط LED بطول 5 أمتار + جهاز تحكم', 'en' => 'LED strip 5 m + remote'],
                'short' => [
                    'fr' => 'Ruban LED adhésif 5 m, couleurs et intensité réglables par télécommande.',
                    'ar' => 'شريط LED لاصق بطول 5 أمتار، ألوان وشدة قابلة للضبط بجهاز التحكم.',
                    'en' => 'Adhesive LED strip 5 m, colours and brightness adjustable by remote.',
                ],
                'description' => [
                    'fr' => 'Un ruban LED adhésif de 5 m avec télécommande : couleurs, intensité et modes. Parfait derrière un meuble TV, sous un placard ou dans une niche.',
                    'ar' => 'شريط LED لاصق بطول 5 أمتار مع جهاز تحكم: ألوان وشدة وأنماط. مثالي خلف وحدة التلفاز أو تحت خزانة أو في تجويف.',
                    'en' => 'A 5 m adhesive LED strip with remote: colours, brightness and modes. Perfect behind a TV unit, under a wardrobe or in a wall niche.',
                ],
            ],
            [
                'sku' => 'TEST-ECL-02',
                'category' => 'eclairage',
                'url_key' => 'plafonnier-led-rond',
                'price' => 320,
                'image' => 'lighting-2.jpg',
                'install_price' => 100,
                'delivery_price' => 30,
                'name' => ['fr' => 'Plafonnier LED rond', 'ar' => 'مصباح سقف LED دائري', 'en' => 'Round LED ceiling panel'],
                'short' => [
                    'fr' => 'Plafonnier LED rond ultra-fin, lumière blanche chaude, pour toutes les pièces.',
                    'ar' => 'مصباح سقف LED دائري فائق النحافة، إضاءة بيضاء دافئة، لكل الغرف.',
                    'en' => 'Ultra-slim round LED ceiling panel, warm white light, for every room.',
                ],
                'description' => [
                    'fr' => 'Un plafonnier LED rond ultra-fin, lumière blanche chaude et uniforme. Il éclaire une chambre, un salon ou un couloir sans éblouir.',
                    'ar' => 'مصباح سقف LED دائري فائق النحافة، إضاءة بيضاء دافئة وموحدة. يضيء غرفة أو صالونا أو ممرا دون إبهار.',
                    'en' => 'An ultra-slim round LED ceiling panel, warm and even white light. It lights a bedroom, living room or hallway without glare.',
                ],
            ],
        ];
    }
}
