<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UnitController extends Controller
{
    /**
     * Display units list with optional search and pagination.
     */
    public function index(Request $request): View
    {
        $query = Unit::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('short_name', 'like', "%{$search}%");
            });
        }

        $units = $query->latest('id')->paginate(10)->withQueryString();

        return view('admin.settings.units', compact('units'));
    }

    /**
     * Store a newly created unit.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'short_name' => ['required', 'string', 'max:50'],
        ]);

        Unit::create($validated);

        return redirect()->route('admin.settings.units')->with('success', 'Unit created successfully!');
    }

    /**
     * Update an existing unit.
     */
    public function update(Request $request, Unit $unit): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'short_name' => ['required', 'string', 'max:50'],
        ]);

        $unit->update($validated);

        return redirect()->route('admin.settings.units')->with('success', 'Unit updated successfully!');
    }

    /**
     * Delete a unit.
     */
    public function destroy(Unit $unit): RedirectResponse
    {
        $unit->delete();

        return redirect()->route('admin.settings.units')->with('success', 'Unit deleted successfully!');
    }
}
