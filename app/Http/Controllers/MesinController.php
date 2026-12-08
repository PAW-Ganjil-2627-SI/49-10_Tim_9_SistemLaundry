<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveMesinRequest;
use App\Models\Mesin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MesinController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->validate(['q' => ['nullable', 'string', 'max:100']])['q'] ?? '';
        $mesins = Mesin::query()
            ->when($search !== '', fn ($query) => $query->whereAny(
                ['kode_mesin', 'merek', 'model'], 'like', '%'.$search.'%',
            ))
            ->latest('id')->paginate(10)->withQueryString();

        return view('mesins.index', compact('mesins', 'search'));
    }

    public function create(): View
    {
        return view('mesins.create');
    }

    public function store(SaveMesinRequest $request): RedirectResponse
    {
        Mesin::create($request->validated());

        return redirect()->route('mesin.index')->with('success', 'Mesin berhasil ditambahkan.');
    }

    public function show(Mesin $mesin): View
    {
        return view('mesins.show', compact('mesin'));
    }

    public function edit(Mesin $mesin): View
    {
        return view('mesins.edit', compact('mesin'));
    }

    public function update(SaveMesinRequest $request, Mesin $mesin): RedirectResponse
    {
        $mesin->update($request->validated());

        return redirect()->route('mesin.index')->with('success', 'Mesin berhasil diperbarui.');
    }

    public function destroy(Mesin $mesin): RedirectResponse
    {
        $mesin->delete();

        return redirect()->route('mesin.index')->with('success', 'Mesin berhasil dihapus.');
    }
}
