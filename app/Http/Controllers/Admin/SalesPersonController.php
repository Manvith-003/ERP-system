<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SalesPerson;
use Illuminate\Http\Request;

class SalesPersonController extends Controller
{
    public function index(Request $request)
    {
        $query = SalesPerson::where('created_by', auth('admin')->id())->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%")
                  ->orWhere('sales_person_code', 'like', "%{$search}%");
            });
        }

        $salesPersons = $query->paginate(15);

        return view('admin.sales-persons.index', compact('salesPersons'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sales_person_code' => 'nullable|string|max:50|unique:sales_persons,sales_person_code',
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:50',
        ]);

        if (!empty($validated['sales_person_code'])) {
            $code = $validated['sales_person_code'];
        } else {
            $last = SalesPerson::orderBy('id', 'desc')->first();
            $nextNum = 1001;
            if ($last && preg_match('/SP-(\d+)/', $last->sales_person_code, $m)) {
                $nextNum = ((int) $m[1]) + 1;
            }
            $code = 'SP-' . $nextNum;
        }

        SalesPerson::create([
            'created_by' => auth('admin')->id(),
            'sales_person_code' => $code,
            'name' => $validated['name'],
            'mobile' => $validated['mobile'],
            'status' => $request->has('status'),
        ]);

        return redirect()->route('admin.sales-persons.index')->with('success', 'Sales person added successfully.');
    }

    public function update(Request $request, $id)
    {
        $sp = SalesPerson::where('created_by', auth('admin')->id())->findOrFail($id);

        $validated = $request->validate([
            'sales_person_code' => 'required|string|max:50|unique:sales_persons,sales_person_code,' . $sp->id,
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:50',
        ]);

        $sp->update([
            'sales_person_code' => $validated['sales_person_code'],
            'name' => $validated['name'],
            'mobile' => $validated['mobile'],
            'status' => $request->has('status'),
        ]);

        return redirect()->route('admin.sales-persons.index')->with('success', 'Sales person updated successfully.');
    }

    public function toggleStatus($id)
    {
        $sp = SalesPerson::where('created_by', auth('admin')->id())->findOrFail($id);
        $sp->status = !$sp->status;
        $sp->save();

        return redirect()->back()->with('success', 'Sales person status updated.');
    }

    public function destroy($id)
    {
        $sp = SalesPerson::where('created_by', auth('admin')->id())->findOrFail($id);
        $sp->delete();

        return redirect()->route('admin.sales-persons.index')->with('success', 'Sales person deleted successfully.');
    }
}
