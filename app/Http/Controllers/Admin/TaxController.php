<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tax;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaxController extends Controller
{
    /**
     * Display taxes list with optional search and pagination.
     */
    public function index(Request $request): View
    {
        $query = Tax::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhere('rate', 'like', "%{$search}%");
            });
        }

        $taxes = $query->latest('id')->paginate(10)->withQueryString();

        return view('admin.settings.taxes', compact('taxes'));
    }

    /**
     * Store a newly created tax.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'string', 'in:Single,Multiple'],
            'rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        Tax::create($validated);

        return redirect()->route('admin.settings.taxes')->with('success', 'Tax created successfully!');
    }

    /**
     * Update an existing tax.
     */
    public function update(Request $request, Tax $tax): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'string', 'in:Single,Multiple'],
            'rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $tax->update($validated);

        return redirect()->route('admin.settings.taxes')->with('success', 'Tax updated successfully!');
    }

    /**
     * Delete a tax.
     */
    public function destroy(Tax $tax): RedirectResponse
    {
        $tax->delete();

        return redirect()->route('admin.settings.taxes')->with('success', 'Tax deleted successfully!');
    }
}
