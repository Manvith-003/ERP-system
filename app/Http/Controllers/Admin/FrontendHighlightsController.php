<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontendHighlightsController extends Controller
{
    /**
     * Display service highlights page.
     */
    public function index(): View
    {
        $highlights = Setting::where('key', 'service_highlights')->value('value') ?? '[]';
        $highlightsLayout = Setting::where('key', 'service_highlights_layout')->value('value') ?? 'left';
        
        $storeBenefits = Setting::where('key', 'store_benefits')->value('value') ?? '[]';
        $storeBenefitsLayout = Setting::where('key', 'store_benefits_layout')->value('value') ?? 'left';

        return view('admin.settings.frontend.service-highlights', compact(
            'highlights',
            'highlightsLayout',
            'storeBenefits',
            'storeBenefitsLayout'
        ));
    }

    /**
     * Save service highlights & store benefits via JSON API.
     */
    public function update(Request $request): JsonResponse
    {
        Setting::updateOrCreate(
            ['key' => 'service_highlights'],
            ['value' => json_encode($request->input('highlights', []))]
        );

        Setting::updateOrCreate(
            ['key' => 'service_highlights_layout'],
            ['value' => $request->input('highlightsLayout', 'left')]
        );

        Setting::updateOrCreate(
            ['key' => 'store_benefits'],
            ['value' => json_encode($request->input('storeBenefits', []))]
        );

        Setting::updateOrCreate(
            ['key' => 'store_benefits_layout'],
            ['value' => $request->input('storeBenefitsLayout', 'left')]
        );

        return response()->json(['success' => true]);
    }
}
