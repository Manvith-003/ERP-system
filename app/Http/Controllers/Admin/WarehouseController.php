<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WarehouseController extends Controller
{
    /**
     * Display a paginated listing of warehouses.
     */
    public function index(Request $request): View
    {
        $query = Warehouse::query()->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $warehouses = $query->paginate(15)->withQueryString();

        return view('admin.settings.warehouses.index', compact('warehouses'));
    }

    /**
     * Show the warehouse creation form.
     */
    public function create(): View
    {
        return view('admin.settings.warehouses.create');
    }

    /**
     * Store a newly created warehouse.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:warehouses,slug'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:100'],
            'billing_address' => ['nullable', 'string'],
            'bank_details' => ['nullable', 'string'],
            'terms_and_conditions' => ['nullable', 'string'],
            'warehouse_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'warehouse_dark_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'signature' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'customers_visibility' => ['nullable', 'string', 'in:all,warehouse_only'],
            'suppliers_visibility' => ['nullable', 'string', 'in:all,warehouse_only'],
            'products_visibility' => ['nullable', 'string', 'in:all,warehouse_only'],
            'pos_default_status' => ['nullable', 'string', 'in:delivered,ordered,pending'],
        ]);

        if (empty($validated['slug'])) {
            $baseSlug = Str::slug($validated['name']);
            $validated['slug'] = $baseSlug ?: 'warehouse-' . Str::random(5);
            $count = Warehouse::where('slug', 'like', "{$validated['slug']}%")->count();
            if ($count > 0) {
                $validated['slug'] .= '-' . ($count + 1);
            }
        }

        $validated['show_email_on_invoice'] = $request->has('show_email_on_invoice');
        $validated['show_phone_on_invoice'] = $request->has('show_phone_on_invoice');
        $validated['show_mrp_on_invoice'] = $request->input('show_mrp_on_invoice', '1') === '1';
        $validated['status'] = true;

        // Image uploads
        if ($request->hasFile('warehouse_logo')) {
            $validated['warehouse_logo'] = $request->file('warehouse_logo')->store('warehouses', 'public');
        }
        if ($request->hasFile('warehouse_dark_logo')) {
            $validated['warehouse_dark_logo'] = $request->file('warehouse_dark_logo')->store('warehouses', 'public');
        }
        if ($request->hasFile('signature')) {
            $validated['signature'] = $request->file('signature')->store('warehouses', 'public');
        }

        Warehouse::create($validated);

        return redirect()->route('admin.settings.warehouses.index')->with('success', 'Warehouse created successfully.');
    }

    /**
     * Show edit warehouse view.
     */
    public function edit(Warehouse $warehouse): View
    {
        return view('admin.settings.warehouses.create', compact('warehouse'));
    }

    /**
     * Update existing warehouse.
     */
    public function update(Request $request, Warehouse $warehouse): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('warehouses', 'slug')->ignore($warehouse->id)],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:100'],
            'billing_address' => ['nullable', 'string'],
            'bank_details' => ['nullable', 'string'],
            'terms_and_conditions' => ['nullable', 'string'],
            'warehouse_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'warehouse_dark_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'signature' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'customers_visibility' => ['nullable', 'string', 'in:all,warehouse_only'],
            'suppliers_visibility' => ['nullable', 'string', 'in:all,warehouse_only'],
            'products_visibility' => ['nullable', 'string', 'in:all,warehouse_only'],
            'pos_default_status' => ['nullable', 'string', 'in:delivered,ordered,pending'],
        ]);

        $validated['show_email_on_invoice'] = $request->has('show_email_on_invoice');
        $validated['show_phone_on_invoice'] = $request->has('show_phone_on_invoice');
        $validated['show_mrp_on_invoice'] = $request->input('show_mrp_on_invoice', '1') === '1';

        if ($request->hasFile('warehouse_logo')) {
            $validated['warehouse_logo'] = $request->file('warehouse_logo')->store('warehouses', 'public');
        }
        if ($request->hasFile('warehouse_dark_logo')) {
            $validated['warehouse_dark_logo'] = $request->file('warehouse_dark_logo')->store('warehouses', 'public');
        }
        if ($request->hasFile('signature')) {
            $validated['signature'] = $request->file('signature')->store('warehouses', 'public');
        }

        $warehouse->update($validated);

        return redirect()->route('admin.settings.warehouses.index')->with('success', 'Warehouse updated successfully.');
    }

    /**
     * Remove the specified warehouse from storage.
     */
    public function destroy(Warehouse $warehouse): RedirectResponse
    {
        $warehouse->delete();

        return redirect()->route('admin.settings.warehouses.index')->with('success', 'Warehouse deleted successfully.');
    }
}
