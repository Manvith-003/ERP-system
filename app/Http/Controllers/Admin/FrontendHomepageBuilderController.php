<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FrontendHomepageBuilderController extends Controller
{
    /**
     * Display homepage builder UI.
     */
    public function index(): View
    {
        $sections = Setting::where('key', 'homepage_builder_sections')->value('value');
        $builderSettings = Setting::where('key', 'homepage_builder_settings')->value('value');

        return view('admin.settings.frontend.homepage-builder', compact('sections', 'builderSettings'));
    }

    /**
     * Update homepage builder sections and settings.
     */
    public function update(Request $request): JsonResponse
    {
        try {
            Setting::updateOrCreate(
                ['key' => 'homepage_builder_sections'],
                ['value' => json_encode($request->input('sections', []))]
            );

            Setting::updateOrCreate(
                ['key' => 'homepage_builder_settings'],
                ['value' => json_encode($request->input('settings', []))]
            );

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Error saving builder: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Display Homepage Banners blade view.
     */
    public function bannersPage(): View
    {
        return view('admin.settings.frontend.homepage-banners');
    }

    /**
     * API: Get two column promotional banners.
     */
    public function getBanners(): JsonResponse
    {
        $banners = Setting::where('key', 'two_column_banners')->value('value');
        $banners = $banners ? json_decode($banners, true) : [];
        return response()->json(['success' => true, 'data' => $banners]);
    }

    /**
     * API: Update two column promotional banners with image uploads.
     */
    public function updateBanners(Request $request): JsonResponse
    {
        $banners = json_decode($request->input('banners_data', '[]'), true);
        
        $existingBanners = Setting::where('key', 'two_column_banners')->value('value');
        $existingBanners = $existingBanners ? json_decode($existingBanners, true) : [];

        for ($i = 0; $i < count($banners); $i++) {
            if ($request->hasFile("image_{$i}")) {
                $file = $request->file("image_{$i}");
                $filename = time() . '_' . $i . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
                $file->storeAs('banners', $filename, 'public');
                $banners[$i]['previewUrl'] = '/storage/banners/' . $filename;
                
                if (isset($existingBanners[$i]['previewUrl']) && strpos($existingBanners[$i]['previewUrl'], '/storage/banners/') !== false) {
                    $oldPath = str_replace('/storage/banners/', 'banners/', $existingBanners[$i]['previewUrl']);
                    Storage::disk('public')->delete($oldPath);
                }
            } else {
                $banners[$i]['previewUrl'] = $existingBanners[$i]['previewUrl'] ?? null;
            }
        }

        Setting::updateOrCreate(
            ['key' => 'two_column_banners'],
            ['value' => json_encode($banners)]
        );

        return response()->json(['success' => true]);
    }
}
