<?php

namespace Simo\Services\Http\Controllers\Shop;

use Simo\Services\Support\CatalogueList;
use Webkul\Shop\Http\Controllers\Controller;

class CatalogueController extends Controller
{
    public function __construct(
        protected CatalogueList $catalogueList
    ) {}

    public function index()
    {
        return view('simo-services::shop.catalogues.index', [
            'catalogues' => $this->catalogueList->all(),
        ]);
    }
}
