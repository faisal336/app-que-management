<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Branch;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $branches = Branch::active()->get();
        $settings = Setting::whereNull('branch_id')->get()->groupBy('group');
        return view('admin.settings.index', compact('branches', 'settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'settings' => 'required|array',
            'settings.*.key' => 'required|string',
            'settings.*.value' => 'nullable|string',
        ]);

        foreach ($request->settings as $setting) {
            Setting::setValue(
                $setting['key'],
                $setting['value'],
                $setting['group'] ?? 'general',
                $setting['branch_id'] ?? null
            );
        }

        return back()->with('success', 'Settings saved successfully.');
    }
}