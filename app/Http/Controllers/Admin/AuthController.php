<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the admin login view.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        if (Auth::guard('store')->check()) {
            return redirect()->route('store.dashboard');
        }

        return view('admin.login');
    }

    /**
     * Handle the admin login request (supports both Web form and AJAX/JSON).
     */
    public function login(Request $request): JsonResponse|RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        // Check credentials with admin guard and is_active check
        if (! Auth::guard('admin')->attempt(array_merge($credentials, ['is_active' => true]), $remember)) {
            if (Auth::guard('store')->attempt(array_merge($credentials, ['is_active' => true]), $remember)) {
                $request->session()->regenerate();

                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Login successful',
                        'redirect_url' => route('store.dashboard'),
                    ]);
                }

                return redirect()->route('store.dashboard');
            }

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'The provided credentials do not match our records or the account is inactive.',
                    'errors' => [
                        'email' => ['Invalid credentials or inactive account.'],
                    ],
                ], 422);
            }

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        $request->session()->regenerate();

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'redirect_url' => route('admin.dashboard'),
                'admin' => [
                    'id' => Auth::guard('admin')->id(),
                    'name' => Auth::guard('admin')->user()?->name,
                    'email' => Auth::guard('admin')->user()?->email,
                ],
            ]);
        }

        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * Handle admin logout.
     */
    public function logout(Request $request): JsonResponse|RedirectResponse
    {
        Auth::guard('admin')->logout();
        Auth::guard('store')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Logged out successfully',
                'redirect_url' => route('admin.login'),
            ]);
        }

        return redirect()->route('admin.login');
    }
}
