<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->validate(['q' => ['nullable', 'string', 'max:100']])['q'] ?? '';
        $customers = Customer::query()
            ->when($search !== '', fn ($query) => $query->whereAny(
                ['nama_customer', 'no_hp'], 'like', '%'.$search.'%',
            ))
            ->latest('id')->paginate(10)->withQueryString();

        return view('customer.index', compact('customers', 'search'));
    }

    public function create(): View
    {
        return view('customer.create');
    }

    public function store(SaveCustomerRequest $request): RedirectResponse
    {
        Customer::create($request->validated());

        return redirect()->route('customer.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function show(Customer $customer): View
    {
        return view('customer.show', compact('customer'));
    }

    public function edit(Customer $customer): View
    {
        return view('customer.edit', compact('customer'));
    }

    public function update(SaveCustomerRequest $request, Customer $customer): RedirectResponse
    {
        $customer->update($request->validated());

        return redirect()->route('customer.index')->with('success', 'Pelanggan berhasil diperbarui.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return redirect()->route('customer.index')->with('success', 'Pelanggan berhasil dihapus.');
    }
}
