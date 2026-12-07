<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontendSocialIconsController extends Controller
{
    /**
     * Display social & payment icons admin page.
     */
    public function index(): View
    {
        $settings = Setting::whereIn('key', [
            'social_icons',
            'payment_icons',
        ])->pluck('value', 'key')->toArray();

        return view('admin.settings.frontend.social-payment-icons', compact('settings'));
    }

    /**
     * Update social links.
     */
    public function updateSocial(Request $request): JsonResponse
    {
        Setting::updateOrCreate(
            ['key' => 'social_icons'],
            ['value' => json_encode($request->input('social_icons', []))]
        );

        return response()->json(['success' => true]);
    }

    /**
     * Update payment badges.
     */
    public function updatePayment(Request $request): JsonResponse
    {
        Setting::updateOrCreate(
            ['key' => 'payment_icons'],
            ['value' => json_encode($request->input('payment_icons', []))]
        );

        return response()->json(['success' => true]);
    }
}
