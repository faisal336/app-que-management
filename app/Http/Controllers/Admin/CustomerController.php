<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomerRequest;
use App\DataTables\CustomerDataTable;
use App\Models\Customer;
use App\Models\Branch;

class CustomerController extends Controller
{
    public function index(CustomerDataTable $dataTable)
    {
        $branches = Branch::active()->get();
        return $dataTable->render('admin.customers.index', compact('branches'));
    }

    public function create()
    {
        $branches = Branch::active()->get();
        return view('admin.customers.create', compact('branches'));
    }

    public function store(StoreCustomerRequest $request)
    {
        Customer::create($request->validated());
        return redirect()->route('admin.customers.index')->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer)
    {
        $customer->load(['branch', 'appointments' => fn($q) => $q->latest()->limit(10), 'payments', 'loyaltyTransactions']);
        return view('admin.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $branches = Branch::active()->get();
        return view('admin.customers.edit', compact('customer', 'branches'));
    }

    public function update(StoreCustomerRequest $request, Customer $customer)
    {
        $customer->update($request->validated());
        return redirect()->route('admin.customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return response()->json(['success' => true]);
    }
}