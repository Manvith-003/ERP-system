<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class SliderController extends Controller
{
    /**
     * Show hero banner admin page.
     */
    public function page(): View
    {
        return view('admin.settings.frontend.hero-banner');
    }

    /**
     * API: List all sliders.
     */
    public function index(): JsonResponse
    {
        $sliders = Slider::orderBy('order', 'asc')->get();
        return response()->json($sliders);
    }

    /**
     * API: Store a new slider.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
            'order' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $imagePath = '';
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
            $file->storeAs('sliders', $filename, 'public');
            $imagePath = '/storage/sliders/' . $filename;
        }

        $slider = Slider::create([
            'image' => $imagePath,
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'button_label' => $request->input('button_label'),
            'redirect_link' => $request->input('redirect_link'),
            'order' => $request->input('order', 0) ?? 0,
        ]);

        return response()->json(['success' => true, 'data' => $slider]);
    }

    /**
     * API: Update an existing slider.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $slider = Slider::find($id);
        if (!$slider) {
            return response()->json(['success' => false, 'message' => 'Slider not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'order' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        if ($request->hasFile('image')) {
            $oldImagePath = str_replace('/storage/', '', $slider->image);
            if (Storage::disk('public')->exists($oldImagePath)) {
                Storage::disk('public')->delete($oldImagePath);
            }

            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
            $file->storeAs('sliders', $filename, 'public');
            $slider->image = '/storage/sliders/' . $filename;
        }

        $slider->title = $request->input('title');
        $slider->description = $request->input('description');
        $slider->button_label = $request->input('button_label');
        $slider->redirect_link = $request->input('redirect_link');
        if ($request->has('order')) {
            $slider->order = $request->input('order', 0);
        }
        $slider->save();

        return response()->json(['success' => true, 'data' => $slider]);
    }

    /**
     * API: Delete a slider.
     */
    public function destroy($id): JsonResponse
    {
        $slider = Slider::find($id);
        if (!$slider) {
            return response()->json(['success' => false, 'message' => 'Slider not found'], 404);
        }

        $oldImagePath = str_replace('/storage/', '', $slider->image);
        if (Storage::disk('public')->exists($oldImagePath)) {
            Storage::disk('public')->delete($oldImagePath);
        }

        $slider->delete();

        return response()->json(['success' => true]);
    }
}
