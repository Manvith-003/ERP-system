<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffController extends Controller
{
    /**
     * Display a listing of staff members with search and filter.
     */
    public function index(Request $request): View
    {
        $query = Admin::with(['role'])
            ->where(function ($q) {
                $q->where('is_it_team', false)->orWhereNull('is_it_team');
            });

        if ($search = trim($request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhere('staff_code', 'like', "%{$search}%");
            });
        }

        $staffMembers = $query->latest('id')->paginate(10)->withQueryString();

        return view('admin.staff.index', compact('staffMembers', 'search'));
    }

    /**
     * Show the form for creating a new staff member.
     */
    public function create(): View
    {
        $roles = Role::orderBy('display_name')->get();
        return view('admin.staff.create', compact('roles'));
    }

    /**
     * Store a newly created staff member in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'staff_code' => ['nullable', 'string', 'max:50', 'unique:admins,staff_code'],
            'email' => ['required', 'email', 'max:255', 'unique:admins,email'],
            'phone' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:6'],
            'role_id' => ['nullable', 'exists:roles,id'],
            'status' => ['required', 'in:enabled,disabled'],
            'address' => ['nullable', 'string', 'max:1000'],
            'profile_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
        ]);

        $profileImagePath = null;
        if ($request->hasFile('profile_image')) {
            $profileImagePath = $request->file('profile_image')->store('staff_profiles', 'public');
        }

        // Use provided staff_code or generate next staff code: EMP-100X
        if ($request->filled('staff_code')) {
            $staffCode = $request->staff_code;
        } else {
            $lastStaff = Admin::whereNotNull('staff_code')->orderBy('id', 'desc')->first();
            $nextNum = 1001;
            if ($lastStaff && preg_match('/EMP-(\d+)/', $lastStaff->staff_code, $matches)) {
                $nextNum = ((int)$matches[1]) + 1;
            }
            $staffCode = 'EMP-' . $nextNum;
        }

        $incentives = collect($request->input('incentives', []))
            ->filter(fn ($row) => ($row['from_amount'] ?? '') !== '' || ($row['to_amount'] ?? '') !== '' || ($row['percent'] ?? '') !== '')
            ->values()
            ->all();

        Admin::create([
            'staff_code' => $staffCode,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone'],
            'password' => $validated['password'],
            'role_id' => $validated['role_id'] ?? null,
            'is_active' => $validated['status'] === 'enabled',
            'address' => $validated['address'] ?? null,
            'incentives' => $incentives,
            'profile_image' => $profileImagePath,
        ]);

        return redirect()->route('admin.staff.index')->with('success', 'Staff member created successfully.');
    }

    /**
     * Show the form for editing the specified staff member.
     */
    public function edit(Admin $staff): View
    {
        $roles = Role::orderBy('display_name')->get();
        return view('admin.staff.edit', compact('staff', 'roles'));
    }

    /**
     * Update the specified staff member in storage.
     */
    public function update(Request $request, Admin $staff): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'staff_code' => ['nullable', 'string', 'max:50', Rule::unique('admins', 'staff_code')->ignore($staff->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('admins', 'email')->ignore($staff->id)],
            'phone' => ['required', 'string', 'max:50'],
            'password' => ['nullable', 'string', 'min:6'],
            'role_id' => ['nullable', 'exists:roles,id'],
            'status' => ['required', 'in:enabled,disabled'],
            'address' => ['nullable', 'string', 'max:1000'],
            'profile_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
        ]);

        $incentives = collect($request->input('incentives', []))
            ->filter(fn ($row) => ($row['from_amount'] ?? '') !== '' || ($row['to_amount'] ?? '') !== '' || ($row['percent'] ?? '') !== '')
            ->values()
            ->all();

        $updateData = [
            'name' => $validated['name'],
            'staff_code' => $request->filled('staff_code') ? $request->staff_code : $staff->staff_code,
            'email' => $validated['email'],
            'phone_number' => $validated['phone'],
            'role_id' => $validated['role_id'] ?? null,
            'is_active' => $validated['status'] === 'enabled',
            'address' => $validated['address'] ?? null,
            'incentives' => $incentives,
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = $validated['password'];
        }

        if ($request->hasFile('profile_image')) {
            if ($staff->profile_image && Storage::disk('public')->exists($staff->profile_image)) {
                Storage::disk('public')->delete($staff->profile_image);
            }
            $updateData['profile_image'] = $request->file('profile_image')->store('staff_profiles', 'public');
        }

        $staff->update($updateData);

        return redirect()->route('admin.staff.index')->with('success', 'Staff member updated successfully.');
    }

    /**
     * Remove the specified staff member from storage.
     */
    public function destroy(Admin $staff): RedirectResponse
    {
        // Prevent deleting currently logged in admin or user ID 1
        if (auth('admin')->id() === $staff->id || $staff->id === 1) {
            return redirect()->route('admin.staff.index')->with('error', 'Cannot delete current logged-in super administrator.');
        }

        if ($staff->profile_image && Storage::disk('public')->exists($staff->profile_image)) {
            Storage::disk('public')->delete($staff->profile_image);
        }

        $staff->delete();

        return redirect()->route('admin.staff.index')->with('success', 'Staff member deleted successfully.');
    }
}
