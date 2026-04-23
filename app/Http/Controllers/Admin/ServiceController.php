<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Models\Service;
use App\Models\Branch;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::withCount('appointments')->paginate(15);
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        $branches = Branch::active()->get();
        return view('admin.services.create', compact('branches'));
    }

    public function store(StoreServiceRequest $request)
    {
        $service = Service::create($request->validated());

        if ($request->has('branches')) {
            $service->branches()->sync($request->branches);
        }

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
    }

    public function edit(Service $service)
    {
        $branches = Branch::active()->get();
        $service->load('branches');
        return view('admin.services.edit', compact('service', 'branches'));
    }

    public function update(StoreServiceRequest $request, Service $service)
    {
        $service->update($request->validated());

        if ($request->has('branches')) {
            $service->branches()->sync($request->branches);
        }

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
    }
}