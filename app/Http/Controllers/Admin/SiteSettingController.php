<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::all();
        $settingsArray = [];
        foreach ($settings as $setting) {
            // table uses 'name' and 'value' columns
            $settingsArray[$setting->name] = $setting->value;
        }

        return view('admin.settings.index', compact('settingsArray', 'settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'address' => 'required|string|max:500',
            'schedule' => 'nullable|string|max:500',
            'facebook' => 'nullable|string|max:500',
            'instagram' => 'nullable|string|max:500',
            'tiktok' => 'nullable|string|max:500',
            'google_maps' => 'nullable|string|max:1000',
        ]);

        foreach ($validated as $key => $value) {
            // table columns: 'name' and 'value'
            SiteSetting::updateOrCreate(
                ['name' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'Setări actualizate cu succes!');
    }
}
