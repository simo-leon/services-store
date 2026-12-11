<?php

namespace Simo\Services\Http\Controllers\Shop;

use Simo\Services\Http\Requests\InquiryRequest;
use Simo\Services\Repositories\InquiryRepository;
use Simo\Services\Support\AdminNotifier;
use Webkul\Shop\Http\Controllers\Controller;

class InquiryController extends Controller
{
    public function __construct(
        protected InquiryRepository $inquiryRepository
    ) {}

    public function store(InquiryRequest $request)
    {
        $inquiry = $this->inquiryRepository->create([
            'name' => $request->input('name'),
            'phone' => $this->normalizePhone($request->input('phone')),
            'question' => $request->input('question'),
            'status' => 'new',
        ]);

        AdminNotifier::notifyInquiry($inquiry);

        return redirect()
            ->back()
            ->with('inquiry_success', trans('simo-services::app.shop.inquiries.created'));
    }

    /**
     * Moroccan numbers are stored in one form (+212…) whether the
     * customer typed 06… or +2126….
     */
    protected function normalizePhone(string $phone): string
    {
        $phone = (string) preg_replace('/[\s\-]/', '', $phone);

        if (str_starts_with($phone, '0')) {
            return '+212'.substr($phone, 1);
        }

        return $phone;
    }
}
