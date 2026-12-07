<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use App\Models\Warehouse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SupplierController extends Controller
{
    /**
     * Display a listing of suppliers with search and pagination.
     */
    public function index(Request $request): View
    {
        $query = Supplier::with('warehouse');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhere('tax_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $suppliers = $query->latest()->paginate(10)->withQueryString();

        return view('admin.parties.suppliers', compact('suppliers'));
    }

    /**
     * API: Fetch suppliers list (JSON)
     */
    public function apiIndex(Request $request): JsonResponse
    {
        $query = Supplier::with('warehouse');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        $suppliers = $query->latest()->paginate($request->input('per_page', 15));

        return response()->json([
            'status' => 'success',
            'data' => $suppliers
        ]);
    }

    /**
     * Show form to create a supplier.
     */
    public function create(): View
    {
        $warehouses = Warehouse::where('status', true)->orderBy('name')->get();
        return view('admin.parties.create-supplier', compact('warehouses'));
    }

    /**
     * Store newly created supplier.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'warehouse_id' => 'nullable|exists:warehouses,id',
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
            'password' => 'nullable|string|min:6',
            'status' => 'required|in:enabled,disabled',
            'tax_number' => 'nullable|string|max:100',
            'opening_balance' => 'nullable|numeric|min:0',
            'opening_balance_type' => 'required|in:receive,pay',
            'credit_period' => 'nullable|integer|min:0',
            'credit_limit' => 'nullable|numeric|min:0',
            'billing_address' => 'nullable|string',
            'shipping_address' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('profile_image')) {
            $path = $request->file('profile_image')->store('suppliers', 'public');
            $validated['profile_image'] = $path;
        }

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['opening_balance'] = $validated['opening_balance'] ?? 0;
        $validated['credit_limit'] = $validated['credit_limit'] ?? 0;
        $validated['credit_period'] = $validated['credit_period'] ?? 30;

        Supplier::create($validated);

        return redirect()->route('admin.parties.suppliers')->with('success', 'Supplier created successfully.');
    }

    /**
     * Display the specified supplier.
     */
    public function show(Supplier $supplier): View
    {
        $supplier->load('warehouse');
        return view('admin.parties.show-supplier', compact('supplier'));
    }

    /**
     * Show form to edit a supplier.
     */
    public function edit(Supplier $supplier): View
    {
        $warehouses = Warehouse::where('status', true)->orderBy('name')->get();
        return view('admin.parties.edit-supplier', compact('supplier', 'warehouses'));
    }

    /**
     * Update specified supplier.
     */
    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $validated = $request->validate([
            'warehouse_id' => 'nullable|exists:warehouses,id',
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
            'password' => 'nullable|string|min:6',
            'status' => 'required|in:enabled,disabled',
            'tax_number' => 'nullable|string|max:100',
            'opening_balance' => 'nullable|numeric|min:0',
            'opening_balance_type' => 'required|in:receive,pay',
            'credit_period' => 'nullable|integer|min:0',
            'credit_limit' => 'nullable|numeric|min:0',
            'billing_address' => 'nullable|string',
            'shipping_address' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('profile_image')) {
            if ($supplier->profile_image && Storage::disk('public')->exists($supplier->profile_image)) {
                Storage::disk('public')->delete($supplier->profile_image);
            }
            $validated['profile_image'] = $request->file('profile_image')->store('suppliers', 'public');
        }

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $supplier->update($validated);

        return redirect()->route('admin.parties.suppliers')->with('success', 'Supplier updated successfully.');
    }

    /**
     * Remove specified supplier.
     */
    public function destroy(Supplier $supplier): RedirectResponse
    {
        if ($supplier->profile_image && Storage::disk('public')->exists($supplier->profile_image)) {
            Storage::disk('public')->delete($supplier->profile_image);
        }

        $supplier->delete();

        return redirect()->route('admin.parties.suppliers')->with('success', 'Supplier deleted successfully.');
    }
}
