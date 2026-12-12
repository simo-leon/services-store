<?php

namespace Simo\Services\Http\Controllers;

use Illuminate\Http\Resources\Json\JsonResource;
use Webkul\Shop\Http\Controllers\API\ProductController;
use Webkul\Shop\Http\Resources\ProductCardResource;

class RandomRelatedProductController extends ProductController
{
    /**
     * Related products, random from the viewed product's categories.
     *
     * Simo asked for the related section to work without manual
     * relations: every visit shows a reshuffled set of products from
     * the same categories (the viewed product excluded). When the
     * categories hold too few products, the list is topped up with
     * random products from the rest of the store so the section is
     * never empty while other products exist. The core carousel,
     * title and product cards are unchanged.
     */
    public function relatedProducts($id): JsonResource
    {
        $product = $this->productRepository->findOrFail($id);

        $limit = (int) core()->getConfigData('catalog.products.product_view_page.no_of_related_products');

        $limit = $limit > 0 ? min(max($limit, 8), 12) : 8;

        $categoryIds = $product->categories->pluck('id')->all();

        $related = collect();

        if ($categoryIds) {
            $related = $this->randomProducts($product->id, $categoryIds);
        }

        if ($related->count() < $limit) {
            $related = $related->merge(
                $this->randomProducts($product->id, [])
                    ->reject(fn ($item) => $related->contains('id', $item->id))
            );
        }

        return ProductCardResource::collection($related->take($limit)->values());
    }

    /**
     * Random visible products, optionally restricted to categories.
     */
    protected function randomProducts(int $excludeId, array $categoryIds)
    {
        $params = [
            'channel_id' => core()->getCurrentChannel()->id,
            'status' => 1,
            'visible_individually' => 1,
            'limit' => 48,
        ];

        if ($categoryIds) {
            $params['category_id'] = implode(',', $categoryIds);
        }

        return collect($this->productRepository->getAll($params)->items())
            ->reject(fn ($item) => $item->id === $excludeId)
            ->shuffle()
            ->values();
    }
}
