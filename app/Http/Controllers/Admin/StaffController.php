<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStaffRequest;
use App\DataTables\StaffDataTable;
use App\Models\User;
use App\Models\StaffProfile;
use App\Models\Branch;
use App\Models\Service;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index(StaffDataTable $dataTable)
    {
        $branches = Branch::active()->get();
        return $dataTable->render('admin.staff.index', compact('branches'));
    }

    public function create()
    {
        $branches = Branch::active()->get();
        $services = Service::active()->get();
        return view('admin.staff.create', compact('branches', 'services'));
    }

    public function store(StoreStaffRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'branch_id' => $request->branch_id,
            'is_active' => $request->boolean('is_active', true),
        ]);

        StaffProfile::create([
            'user_id' => $user->id,
            'specialization' => $request->specialization,
            'bio' => $request->bio,
            'experience_years' => $request->experience_years ?? 0,
            'max_daily_appointments' => $request->max_daily_appointments ?? 20,
        ]);

        if ($request->has('services')) {
            $user->staffServices()->sync($request->services);
        }

        return redirect()->route('admin.staff.index')->with('success', 'Staff member created successfully.');
    }

    public function show(User $staff)
    {
        $staff->load(['branch', 'staffProfile', 'staffServices', 'appointments' => fn($q) => $q->latest()->limit(10)]);
        return view('admin.staff.show', compact('staff'));
    }

    public function edit(User $staff)
    {
        $branches = Branch::active()->get();
        $services = Service::active()->get();
        $staff->load(['staffProfile', 'staffServices']);
        return view('admin.staff.edit', compact('staff', 'branches', 'services'));
    }

    public function update(StoreStaffRequest $request, User $staff)
    {
        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
            'branch_id' => $request->branch_id,
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $staff->update($userData);

        $staff->staffProfile()->updateOrCreate(
            ['user_id' => $staff->id],
            [
                'specialization' => $request->specialization,
                'bio' => $request->bio,
                'experience_years' => $request->experience_years ?? 0,
                'max_daily_appointments' => $request->max_daily_appointments ?? 20,
            ]
        );

        if ($request->has('services')) {
            $staff->staffServices()->sync($request->services);
        }

        return redirect()->route('admin.staff.index')->with('success', 'Staff member updated successfully.');
    }

    public function destroy(User $staff)
    {
        $staff->delete();
        return response()->json(['success' => true]);
    }
}