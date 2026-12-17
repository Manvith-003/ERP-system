<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ItTeamController extends Controller
{
    public function index()
    {
        $members = Admin::where('is_it_team', true)->latest()->paginate(20)->withQueryString();

        return view('admin.it-team.index', compact('members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email',
            'password' => 'required|string|min:6',
            'phone_number' => 'nullable|string|max:30',
        ]);

        Admin::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone_number' => $validated['phone_number'] ?? null,
            'is_active' => true,
            'is_it_team' => true,
        ]);

        return redirect()->route('admin.it-team.index')
            ->with('success', "IT Team member \"{$validated['name']}\" created successfully.");
    }

    public function toggleStatus($id)
    {
        $member = Admin::where('is_it_team', true)->findOrFail($id);
        $member->update(['is_active' => !$member->is_active]);

        return redirect()->route('admin.it-team.index')
            ->with('success', "Updated status for \"{$member->name}\".");
    }

    public function destroy($id)
    {
        $member = Admin::where('is_it_team', true)->findOrFail($id);
        $name = $member->name;
        $member->delete();

        return redirect()->route('admin.it-team.index')
            ->with('success', "Deleted IT Team member \"{$name}\".");
    }

    public function dashboard()
    {
        return redirect()->route('admin.dashboard');
    }
}
