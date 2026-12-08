<?php

namespace Simo\Services\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Simo\Services\Repositories\ServiceRepository;
use Webkul\Admin\Http\Controllers\Controller;

class ServiceController extends Controller
{
    public function __construct(
        protected ServiceRepository $serviceRepository
    ) {}

    public function index()
    {
        return view('simo-services::admin.services.index', [
            'services' => $this->serviceRepository->all(),
        ]);
    }

    public function edit(int $id)
    {
        $service = $this->serviceRepository->find($id);

        if (! $service) {
            abort(404);
        }

        return view('simo-services::admin.services.edit', [
            'service' => $service,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'price_from' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'name.fr' => ['required', 'string', 'max:255'],
            'name.ar' => ['required', 'string', 'max:255'],
            'name.en' => ['required', 'string', 'max:255'],
            'description.fr' => ['required', 'string'],
            'description.ar' => ['required', 'string'],
            'description.en' => ['required', 'string'],
            'note.fr' => ['nullable', 'string'],
            'note.ar' => ['nullable', 'string'],
            'note.en' => ['nullable', 'string'],
        ]);

        $this->serviceRepository->update([
            'price_from' => $request->input('price_from'),
            'is_active' => $request->boolean('is_active'),
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'note' => $request->input('note'),
        ], $id);

        return redirect()
            ->route('admin.simo.services.services.index')
            ->with('success', trans('simo-services::app.admin.services.updated'));
    }
}
