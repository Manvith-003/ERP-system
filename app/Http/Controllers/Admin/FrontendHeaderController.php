<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontendHeaderController extends Controller
{
    public function index(): View
    {
        $settings = Setting::whereIn('key', [
            'enable_marquee',
            'marquee_text',
            'marquee_speed',
            'marquee_direction',
            'marquee_bg_color',
            'marquee_text_color',
            'marquee_font_size',
            'utility_text',
            'utility_text_color',
            'icon_color',
            'sticky_header',
        ])->pluck('value', 'key')->toArray();

        return view('admin.settings.frontend.header', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->only([
            'enable_marquee',
            'marquee_text',
            'marquee_speed',
            'marquee_direction',
            'marquee_bg_color',
            'marquee_text_color',
            'marquee_font_size',
            'utility_text',
            'utility_text_color',
            'icon_color',
            'sticky_header',
        ]);

        $data['enable_marquee'] = $request->has('enable_marquee') ? '1' : '0';
        $data['sticky_header'] = $request->has('sticky_header') ? '1' : '0';

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => (string)$value]);
        }

        return redirect()->back()->with('success', 'Header settings updated successfully!');
    }
}
