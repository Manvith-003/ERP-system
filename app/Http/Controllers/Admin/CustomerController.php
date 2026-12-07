<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Warehouse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers with search and pagination.
     */
    public function index(Request $request): View
    {
        $query = Customer::with('warehouse');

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

        $customers = $query->latest()->paginate(10)->withQueryString();

        return view('admin.parties.customers', compact('customers'));
    }

    /**
     * API: Fetch customer list (JSON)
     */
    public function apiIndex(Request $request): JsonResponse
    {
        $query = Customer::with('warehouse');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        $customers = $query->latest()->paginate($request->input('per_page', 15));

        return response()->json([
            'status' => 'success',
            'data' => $customers
        ]);
    }

    /**
     * Show form to create a customer.
     */
    public function create(): View
    {
        $warehouses = Warehouse::where('status', true)->orderBy('name')->get();
        return view('admin.parties.create-customer', compact('warehouses'));
    }

    /**
     * Store newly created customer.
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
            $path = $request->file('profile_image')->store('customers', 'public');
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

        Customer::create($validated);

        return redirect()->route('admin.parties.customers')->with('success', 'Customer created successfully.');
    }

    /**
     * Display the specified customer.
     */
    public function show(Customer $customer): View
    {
        $customer->load('warehouse');
        return view('admin.parties.show-customer', compact('customer'));
    }

    /**
     * Show form to edit a customer.
     */
    public function edit(Customer $customer): View
    {
        $warehouses = Warehouse::where('status', true)->orderBy('name')->get();
        return view('admin.parties.edit-customer', compact('customer', 'warehouses'));
    }

    /**
     * Update specified customer.
     */
    public function update(Request $request, Customer $customer): RedirectResponse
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
            if ($customer->profile_image && Storage::disk('public')->exists($customer->profile_image)) {
                Storage::disk('public')->delete($customer->profile_image);
            }
            $validated['profile_image'] = $request->file('profile_image')->store('customers', 'public');
        }

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $customer->update($validated);

        return redirect()->route('admin.parties.customers')->with('success', 'Customer updated successfully.');
    }

    /**
     * Remove specified customer.
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        if ($customer->profile_image && Storage::disk('public')->exists($customer->profile_image)) {
            Storage::disk('public')->delete($customer->profile_image);
        }

        $customer->delete();

        return redirect()->route('admin.parties.customers')->with('success', 'Customer deleted successfully.');
    }
}
