<?php

namespace Simo\Services\Http\Controllers\Shop;

use Simo\Services\Http\Requests\InquiryRequest;
use Simo\Services\Repositories\InquiryRepository;
use Webkul\Shop\Http\Controllers\Controller;

class InquiryController extends Controller
{
    public function __construct(
        protected InquiryRepository $inquiryRepository
    ) {}

    public function store(InquiryRequest $request)
    {
        $this->inquiryRepository->create([
            'name' => $request->input('name'),
            'phone' => $request->input('phone'),
            'question' => $request->input('question'),
            'status' => 'new',
        ]);

        return redirect()
            ->back()
            ->with('inquiry_success', trans('simo-services::app.shop.inquiries.created'));
    }
}
