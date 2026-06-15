<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::all();

        return view('site_settings.index', compact('settings'));
    }

    public function update(Request $request, SiteSetting $siteSetting)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'value' => 'nullable|string',
        ]);

        $siteSetting->update($data);

        return redirect()->route('site-settings.index')->with('status', 'Setarea a fost actualizată.');
    }
}
