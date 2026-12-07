<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CurrencyController extends Controller
{
    /**
     * Display currencies list with optional search and pagination.
     */
    public function index(Request $request): View
    {
        $query = Currency::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('symbol', 'like', "%{$search}%");
            });
        }

        $currencies = $query->latest('id')->paginate(10)->withQueryString();

        return view('admin.settings.currencies', compact('currencies'));
    }

    /**
     * Store a newly created currency.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'symbol' => ['required', 'string', 'max:20'],
            'currency_position' => ['required', 'string', 'in:front,behind'],
            'code' => ['required', 'string', 'max:20'],
            'exchange_rate' => ['nullable', 'numeric', 'min:0'],
        ]);

        if (empty($validated['exchange_rate'])) {
            $validated['exchange_rate'] = 1.0;
        }

        Currency::create($validated);

        return redirect()->route('admin.settings.currencies')->with('success', 'Currency created successfully!');
    }

    /**
     * Update an existing currency.
     */
    public function update(Request $request, Currency $currency): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'symbol' => ['required', 'string', 'max:20'],
            'currency_position' => ['required', 'string', 'in:front,behind'],
            'code' => ['required', 'string', 'max:20'],
            'exchange_rate' => ['nullable', 'numeric', 'min:0'],
        ]);

        if (empty($validated['exchange_rate'])) {
            $validated['exchange_rate'] = $currency->exchange_rate ?? 1.0;
        }

        $currency->update($validated);

        return redirect()->route('admin.settings.currencies')->with('success', 'Currency updated successfully!');
    }

    /**
     * Delete a currency.
     */
    public function destroy(Currency $currency): RedirectResponse
    {
        $currency->delete();

        return redirect()->route('admin.settings.currencies')->with('success', 'Currency deleted successfully!');
    }
}
