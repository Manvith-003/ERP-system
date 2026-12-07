<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * User login view.
     */
    public function showLoginForm()
    {
        return view('frontend.user.login');
    }

    /**
     * Process user login.
     */
    public function login(Request $request)
    {
        return redirect()->route('user.dashboard');
    }

    /**
     * User registration view.
     */
    public function showRegisterForm()
    {
        return view('frontend.user.register');
    }

    /**
     * Process user registration.
     */
    public function register(Request $request)
    {
        return redirect()->route('user.dashboard');
    }

    /**
     * User forgot password view.
     */
    public function forgotPassword()
    {
        return view('frontend.user.login');
    }

    /**
     * User dashboard.
     */
    public function dashboard()
    {
        $totalOrders = 0;
        $totalSpent = 0;
        $activeOrders = 0;
        $orders = collect();

        return view('frontend.user.dashboard', compact('totalOrders', 'totalSpent', 'activeOrders', 'orders'));
    }

    /**
     * User orders list.
     */
    public function orders()
    {
        $orders = collect();
        return view('frontend.user.orders', compact('orders'));
    }

    /**
     * User addresses list & management.
     */
    public function addresses()
    {
        $addresses = collect();
        return view('frontend.user.addresses', compact('addresses'));
    }

    /**
     * Store new user address.
     */
    public function storeAddress(Request $request)
    {
        return back()->with('success', 'Address added successfully.');
    }

    /**
     * Set address as default.
     */
    public function setDefaultAddress($id)
    {
        return back()->with('success', 'Default address updated.');
    }

    /**
     * Destroy user address.
     */
    public function destroyAddress($id)
    {
        return back()->with('success', 'Address removed.');
    }

    /**
     * User profile view.
     */
    public function profile()
    {
        return view('frontend.user.profile');
    }

    /**
     * Update user profile.
     */
    public function updateProfile(Request $request)
    {
        return back()->with('success', 'Profile updated successfully.');
    }

    /**
     * User wishlist view.
     */
    public function wishlist()
    {
        $wishlistProducts = collect();
        return view('frontend.user.wishlist', compact('wishlistProducts'));
    }

    /**
     * User logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
