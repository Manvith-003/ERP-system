<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FrontendBrandController extends Controller
{
    /**
     * Display Brand & Colors settings page.
     */
    public function brandColors(): View
    {
        $settings = Setting::whereIn('key', [
            'frontend_website_name',
            'frontend_primary_color',
            'frontend_secondary_color',
            'frontend_bg_color',
            'frontend_dark_logo',
            'frontend_light_logo',
            'frontend_small_dark_logo',
            'frontend_small_light_logo',
            'frontend_favicon',
        ])->pluck('value', 'key')->toArray();

        return view('admin.settings.frontend.brand-colors', compact('settings'));
    }

    /**
     * Update Brand & Colors settings.
     */
    public function updateBrandColors(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'frontend_website_name' => ['required', 'string', 'max:255'],
            'frontend_primary_color' => ['nullable', 'string', 'max:25'],
            'frontend_secondary_color' => ['nullable', 'string', 'max:25'],
            'frontend_bg_color' => ['nullable', 'string', 'max:25'],
            'frontend_dark_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:4096'],
            'frontend_light_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:4096'],
            'frontend_small_dark_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:4096'],
            'frontend_small_light_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:4096'],
            'frontend_favicon' => ['nullable', 'file', 'mimes:ico,png,svg', 'max:2048'],
        ]);

        $settings = [
            'frontend_website_name' => $request->input('frontend_website_name'),
            'frontend_primary_color' => $request->input('frontend_primary_color', '#0e66c4'),
            'frontend_secondary_color' => $request->input('frontend_secondary_color', '#1f2937'),
            'frontend_bg_color' => $request->input('frontend_bg_color', '#ffffff'),
        ];

        // 4 Logo upload slots
        $logoKeys = [
            'frontend_dark_logo',
            'frontend_light_logo',
            'frontend_small_dark_logo',
            'frontend_small_light_logo',
            'frontend_favicon',
        ];

        foreach ($logoKeys as $key) {
            if ($request->hasFile($key)) {
                $old = Setting::where('key', $key)->value('value');
                if ($old && Storage::disk('public')->exists($old)) {
                    Storage::disk('public')->delete($old);
                }
                $settings[$key] = $request->file($key)->store('brand', 'public');
            }
        }

        foreach ($settings as $key => $value) {
            if ($value !== null) {
                Setting::updateOrCreate(['key' => $key], ['value' => (string)$value]);
            }
        }

        return redirect()->back()->with('success', 'Brand & Colors updated successfully!');
    }

    /**
     * Display Store Details settings page.
     */
    public function storeDetails(): View
    {
        $settings = Setting::whereIn('key', [
            'store_company_name',
            'store_website_name',
            'store_phone',
            'store_email',
            'store_state',
            'store_country',
            'store_address',
            'store_footer_about',
            'store_footer_menu_heading',
            'store_copyright_text',
            'frontend_website_name',
        ])->pluck('value', 'key')->toArray();

        // Also fetch admin company settings for fallback
        $companySettings = Setting::whereIn('key', [
            'company_name',
            'company_phone',
            'company_email',
            'company_address',
        ])->pluck('value', 'key')->toArray();

        return view('admin.settings.frontend.store-details', compact('settings', 'companySettings'));
    }

    /**
     * Update Store Details settings.
     */
    public function updateStoreDetails(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_company_name' => ['required', 'string', 'max:255'],
            'store_website_name' => ['nullable', 'string', 'max:255'],
            'store_phone' => ['nullable', 'string', 'max:50'],
            'store_email' => ['nullable', 'email', 'max:255'],
            'store_state' => ['nullable', 'string', 'max:100'],
            'store_country' => ['nullable', 'string', 'max:100'],
            'store_address' => ['nullable', 'string'],
            'store_footer_about' => ['nullable', 'string'],
            'store_footer_menu_heading' => ['nullable', 'string', 'max:100'],
            'store_copyright_text' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => (string)($value ?? '')]);
        }

        return redirect()->back()->with('success', 'Store Details updated successfully!');
    }
}
