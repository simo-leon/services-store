<?php

namespace Simo\Services\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Simo\Services\Models\Inquiry;
use Simo\Services\Repositories\InquiryRepository;
use Webkul\Admin\Http\Controllers\Controller;

class InquiryController extends Controller
{
    public function __construct(
        protected InquiryRepository $inquiryRepository
    ) {}

    public function index(Request $request)
    {
        return view('simo-services::admin.inquiries.index', [
            'inquiries' => $this->inquiryRepository->getFiltered($request->query('status')),
            'counts' => $this->inquiryRepository->countByStatus(),
            'statuses' => Inquiry::STATUSES,
            'currentStatus' => $request->query('status'),
        ]);
    }

    public function show(int $id)
    {
        $inquiry = $this->inquiryRepository->find($id);

        if (! $inquiry) {
            abort(404);
        }

        return view('simo-services::admin.inquiries.show', [
            'inquiry' => $inquiry,
            'statuses' => Inquiry::STATUSES,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'status' => ['required', 'in:'.implode(',', Inquiry::STATUSES)],
        ]);

        $this->inquiryRepository->update([
            'status' => $request->input('status'),
        ], $id);

        return redirect()
            ->route('admin.simo.services.inquiries.index')
            ->with('success', trans('simo-services::app.admin.inquiries.updated'));
    }
}
