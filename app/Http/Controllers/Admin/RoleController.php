<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoleController extends Controller
{
    /**
     * Get system permission modules matrix.
     */
    public static function getPermissionModules(): array
    {
        return [
            ['name' => 'Brands', 'actions' => ['View', 'Add', 'Edit', 'Delete']],
            ['name' => 'Categories', 'actions' => ['View', 'Add', 'Edit', 'Delete']],
            ['name' => 'Variations', 'actions' => ['View', 'Add', 'Edit', 'Delete']],
            ['name' => 'Products', 'actions' => ['View', 'Add', 'Edit', 'Delete']],
            ['name' => 'Expense Categories', 'actions' => ['View', 'Add', 'Edit', 'Delete']],
            ['name' => 'Expenses', 'actions' => ['View', 'Add', 'Edit', 'Delete']],
            ['name' => 'Purchases', 'actions' => ['View', 'Add', 'Edit', 'Delete']],
            ['name' => 'Purchase Return / Dr. Note', 'actions' => ['View', 'Add', 'Edit', 'Delete']],
            ['name' => 'Sales', 'actions' => ['View', 'Add', 'Edit', 'Delete']],
            ['name' => 'Sales Return / Cr. Note', 'actions' => ['View', 'Add', 'Edit', 'Delete']],
            ['name' => 'Order Payments', 'actions' => ['View', 'Add']],
            ['name' => 'Payment In', 'actions' => ['View', 'Add', 'Edit', 'Delete']],
            ['name' => 'Payment Out', 'actions' => ['View', 'Add', 'Edit', 'Delete']],
            ['name' => 'Quotation', 'actions' => ['View', 'Add', 'Edit', 'Delete']],
        ];
    }

    /**
     * Display roles list with search and pagination.
     */
    public function index(Request $request): View
    {
        $query = Role::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('display_name', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $roles = $query->latest('id')->paginate(10)->withQueryString();
        $modules = self::getPermissionModules();

        return view('admin.settings.roles.index', compact('roles', 'modules'));
    }

    /**
     * Show create role page.
     */
    public function create(): View
    {
        $modules = self::getPermissionModules();

        return view('admin.settings.roles.create', compact('modules'));
    }

    /**
     * Store newly created role.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'display_name' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:100', 'unique:roles,name'],
            'description' => ['nullable', 'string', 'max:500'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string'],
        ]);

        $validated['permissions'] = $request->input('permissions', []);

        Role::create($validated);

        return redirect()->route('admin.settings.roles.index')->with('success', 'Role created successfully!');
    }

    /**
     * Show edit role page.
     */
    public function edit(Role $role): View
    {
        $modules = self::getPermissionModules();

        return view('admin.settings.roles.create', compact('role', 'modules'));
    }

    /**
     * Update an existing role.
     */
    public function update(Request $request, Role $role): RedirectResponse
    {
        $validated = $request->validate([
            'display_name' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:100', 'unique:roles,name,' . $role->id],
            'description' => ['nullable', 'string', 'max:500'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string'],
        ]);

        $validated['permissions'] = $request->input('permissions', []);

        $role->update($validated);

        return redirect()->route('admin.settings.roles.index')->with('success', 'Role updated successfully!');
    }

    /**
     * Delete a role.
     */
    public function destroy(Role $role): RedirectResponse
    {
        $role->delete();

        return redirect()->route('admin.settings.roles.index')->with('success', 'Role deleted successfully!');
    }
}
