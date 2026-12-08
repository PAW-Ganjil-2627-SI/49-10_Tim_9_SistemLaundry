<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveServiceRequest;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->validate(['q' => ['nullable', 'string', 'max:100']])['q'] ?? '';
        $services = Service::query()
            ->when($search !== '', fn ($query) => $query->whereAny(
                ['kode_servis', 'nama_servis'], 'like', '%'.$search.'%',
            ))
            ->latest('id')->paginate(10)->withQueryString();

        return view('service.index', compact('services', 'search'));
    }

    public function create(): View
    {
        return view('service.create');
    }

    public function store(SaveServiceRequest $request): RedirectResponse
    {
        Service::create($request->validated());

        return redirect()->route('service.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function show(Service $service): View
    {
        return view('service.show', compact('service'));
    }

    public function edit(Service $service): View
    {
        return view('service.edit', compact('service'));
    }

    public function update(SaveServiceRequest $request, Service $service): RedirectResponse
    {
        $service->update($request->validated());

        return redirect()->route('service.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('service.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
