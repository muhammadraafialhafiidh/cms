<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.settings.index');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'required|string|max:255',
            'app_short_name' => 'required|string|max:50',
            'app_logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
        ]);

        if ($request->hasFile('app_logo')) {
            $logo = $request->file('app_logo');
            $logoName = 'logo_' . time() . '.' . $logo->getClientOriginalExtension();
            $logo->move(public_path('images'), $logoName);
            
            // Delete old logo if exists and not default logo.png
            $oldLogo = app_setting('app_logo');
            if ($oldLogo && $oldLogo !== 'logo.png' && file_exists(public_path('images/' . $oldLogo))) {
                @unlink(public_path('images/' . $oldLogo));
            }
            
            \App\Models\Setting::updateOrCreate(
                ['key' => 'app_logo'],
                ['value' => $logoName]
            );
        }

        \App\Models\Setting::updateOrCreate(['key' => 'app_name'], ['value' => $validated['app_name']]);
        \App\Models\Setting::updateOrCreate(['key' => 'app_short_name'], ['value' => $validated['app_short_name']]);

        // Clear cache
        \Illuminate\Support\Facades\Cache::forget('app_settings');

        return redirect()->back()->with('success', 'Pengaturan web berhasil diperbarui!');
    }
}
