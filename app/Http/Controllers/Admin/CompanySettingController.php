<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CompanySettingController extends Controller
{
    /**
     * Display the company settings edit form.
     */
    public function edit(): View
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        $currencies = \App\Models\Currency::orderBy('name')->get();

        return view('admin.settings.company', compact('settings', 'currencies'));
    }

    /**
     * Update company settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['nullable', 'string', 'max:255'],
            'company_short_name' => ['nullable', 'string', 'max:50'],
            'company_description' => ['nullable', 'string', 'max:1000'],
            'company_email' => ['nullable', 'email', 'max:255'],
            'company_phone' => ['nullable', 'string', 'max:50'],
            'company_address' => ['nullable', 'string'],
            'left_sidebar_theme' => ['nullable', 'string', 'in:dark,light'],
            'primary_color' => ['nullable', 'string', 'max:20'],
            'currency' => ['nullable', 'string', 'max:20'],
            'auto_detect_timezone' => ['nullable', 'boolean'],
            'default_timezone' => ['nullable', 'string', 'max:100'],
            'date_format' => ['nullable', 'string', 'max:50'],
            'time_format' => ['nullable', 'string', 'max:20'],
            'dark_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'light_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'small_dark_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'small_light_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
        ]);

        // File uploads for logos
        $logoFields = ['dark_logo', 'light_logo', 'small_dark_logo', 'small_light_logo'];
        foreach ($logoFields as $logoField) {
            if ($request->hasFile($logoField)) {
                $path = $request->file($logoField)->store('company', 'public');
                Setting::set($logoField, $path);
            }
        }

        // Save boolean toggle
        Setting::set('auto_detect_timezone', $request->has('auto_detect_timezone') ? '1' : '0');

        // Save textual setting values
        $textFields = [
            'company_name',
            'company_short_name',
            'company_description',
            'company_email',
            'company_phone',
            'company_address',
            'left_sidebar_theme',
            'primary_color',
            'currency',
            'default_timezone',
            'date_format',
            'time_format',
        ];

        foreach ($textFields as $field) {
            if (array_key_exists($field, $validated)) {
                Setting::set($field, $validated[$field] ?? '');
            }
        }

        return redirect()->route('admin.settings.company')->with('success', 'Company settings updated successfully.');
    }
}
