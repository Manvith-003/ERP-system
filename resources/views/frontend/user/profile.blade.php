@extends('frontend.layouts.app')
@section('title', 'Profile Settings')

@section('content')
<div class="bg-[#F4F8FB] py-8 px-4 md:px-8">
    <div class="max-w-7xl mx-auto">
        <div>
            <h5 class="text-primary-600 font-bold text-xs tracking-wider uppercase mb-2">My Account</h5>
            <h1 class="text-3xl font-bold text-gray-900">Hello, {{ explode(' ', Auth::user()->name ?? 'User')[0] }}</h1>
            <p class="text-gray-500 mt-2 text-sm">Manage orders, invoices, addresses and account information.</p>
        </div>
    </div>
</div>

<div class="bg-[#F9FAFB] py-10 min-h-screen px-4 md:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar -->
            <div class="w-full lg:w-72 flex-shrink-0">
                @include('frontend.user.sidebar')
            </div>

            <!-- Main Content -->
            <div class="flex-1">
                <div class="mb-6 flex justify-between items-center">
                    <h2 class="text-xl font-bold text-gray-900">Profile Settings</h2>
                    <p class="text-sm text-gray-500 hidden sm:block">Update your contact information and password.</p>
                </div>

                <div class="bg-white rounded-lg border border-gray-100 shadow-sm p-6 lg:p-8">
                    @if(session('success'))
                        <div class="mb-4 bg-green-50 text-green-700 px-4 py-3 rounded relative text-sm border border-green-200">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-900 mb-1.5">Full Name</label>
                                <input type="text" name="name" class="w-full border border-gray-200 rounded-md px-3 py-2 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none" value="{{ old('name', Auth::user()->name) }}" required>
                                @error('name') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-900 mb-1.5">Mobile Number</label>
                                <input type="text" name="mobile" class="w-full border border-gray-200 rounded-md px-3 py-2 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none" value="{{ old('mobile', Auth::user()->mobile) }}">
                                @error('mobile') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-900 mb-1.5">Email Address</label>
                            <input type="email" name="email" class="w-full border border-gray-200 rounded-md px-3 py-2 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none" value="{{ old('email', Auth::user()->email) }}" required>
                            @error('email') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="pt-2">
                            <label class="block text-xs font-bold text-gray-900 mb-1.5">New Password <span class="text-gray-400 font-normal">(leave blank to keep current)</span></label>
                            <input type="password" name="password" class="w-full border border-gray-200 rounded-md px-3 py-2 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none" placeholder="Minimum 8 characters">
                            @error('password') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="bg-[#1464C0] hover:bg-[#10519c] text-white font-medium py-2 px-5 rounded-md text-sm transition">
                                Save Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
