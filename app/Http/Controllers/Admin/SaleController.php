<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $user = auth('admin')->user();
        $isAdmin = $user && ($user->id === 1 || ($user->role && strtolower($user->role->name) === 'administrator'));

        $query = Sale::with(['customer', 'salesPerson', 'creator', 'items'])->latest('sale_date');

        if (auth('store')->check()) {
            $query->where('store_id', auth('store')->id());
        } elseif (!$isAdmin && $user) {
            $query->where('created_by', $user->id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        $sales = $query->paginate(15)->withQueryString();

        return view('admin.sales.index', compact('sales', 'isAdmin'));
    }
}
