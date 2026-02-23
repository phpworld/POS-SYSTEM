<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::first();
        
        if (!$settings) {
            $settings = Setting::create([
                'store_name' => 'Grostore POS',
                'currency' => '₹',
                'currency_code' => 'INR',
                'invoice_format' => 'thermal',
                'tax_percentage' => 0,
            ]);
        }
        
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'currency' => 'required|string|max:10',
            'currency_code' => 'required|string|max:10',
            'invoice_format' => 'required|in:a4,thermal',
            'gst_number' => 'nullable|string|max:20',
            'store_address' => 'nullable|string|max:500',
            'store_phone' => 'nullable|string|max:20',
            'store_email' => 'nullable|email|max:255',
            'tax_percentage' => 'nullable|numeric|min:0|max:100',
            'store_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $settings = Setting::first();

        if (!$settings) {
            $settings = new Setting();
        }

        // Handle logo upload
        if ($request->hasFile('store_logo')) {
            // Delete old logo if exists
            if ($settings->store_logo && Storage::disk('public')->exists($settings->store_logo)) {
                Storage::disk('public')->delete($settings->store_logo);
            }

            $logoPath = $request->file('store_logo')->store('logos', 'public');
            $validated['store_logo'] = $logoPath;
        }

        $settings->fill($validated);
        $settings->save();

        return redirect()->route('admin.settings.index')
            ->with('success', 'Settings updated successfully.');
    }
}
