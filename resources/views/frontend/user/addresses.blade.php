@extends('frontend.layouts.app')
@section('title', 'Saved Addresses')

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
                    <h2 class="text-xl font-bold text-gray-900">Saved Addresses</h2>
                    <p class="text-sm text-gray-500 hidden sm:block">Use saved addresses for a faster checkout.</p>
                </div>

                @php
                    $addresses = Auth::user()->addresses()->latest()->get();
                @endphp

                @if(session('success'))
                    <div class="mb-6 bg-green-50 text-green-700 px-4 py-3 rounded relative text-sm border border-green-200">
                        {{ session('success') }}
                    </div>
                @endif

                @if($addresses->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                    @foreach($addresses as $address)
                    <div class="border {{ $address->is_default ? 'border-primary-500 bg-primary-50' : 'border-gray-200 bg-white' }} rounded-lg p-5 relative">
                        @if($address->is_default)
                            <span class="absolute top-4 right-4 bg-primary-100 text-primary-700 text-[10px] font-bold px-2 py-1 rounded">DEFAULT</span>
                        @endif
                        <h4 class="font-bold text-gray-900 mb-1">{{ $address->full_name }}</h4>
                        <p class="text-sm text-gray-600 mb-1">{{ $address->mobile }}</p>
                        <p class="text-sm text-gray-500 mb-4 leading-relaxed">
                            {{ $address->address }}<br>
                            @if($address->landmark) {{ $address->landmark }}<br> @endif
                            {{ $address->city }}, {{ $address->state }} {{ $address->pin_code }}
                        </p>
                        
                        <div class="flex items-center gap-3 mt-auto">
                            @if(!$address->is_default)
                            <form action="{{ route('addresses.setDefault', $address->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-xs font-semibold text-primary-600 hover:text-primary-800">Set as Default</button>
                            </form>
                            @endif
                            
                            <form action="{{ route('addresses.destroy', $address->id) }}" method="POST" class="{{ !$address->is_default ? 'ml-auto' : '' }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-500 hover:text-red-700" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

                <div class="bg-white rounded-lg border border-gray-100 shadow-sm p-6 lg:p-8">
                    <div class="mb-6 border-b border-gray-100 pb-4">
                        <h3 class="text-lg font-bold text-gray-900">Add New Address</h3>
                        <p class="text-xs text-gray-500 mt-1">Enter a complete delivery address.</p>
                    </div>

                    <form action="{{ route('addresses.store') }}" method="POST" class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-900 mb-1.5">Full Name</label>
                                <input type="text" name="full_name" class="w-full border border-gray-200 rounded-md px-3 py-2 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none" value="{{ old('full_name', Auth::user()->name) }}" required>
                                @error('full_name') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-900 mb-1.5">Mobile</label>
                                <input type="text" name="mobile" class="w-full border border-gray-200 rounded-md px-3 py-2 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none" value="{{ old('mobile', Auth::user()->mobile) }}" required>
                                @error('mobile') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-900 mb-1.5">Address</label>
                            <input type="text" name="address" class="w-full border border-gray-200 rounded-md px-3 py-2 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none" value="{{ old('address') }}" required>
                            @error('address') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-900 mb-1.5">Landmark / Address 2</label>
                            <input type="text" name="landmark" class="w-full border border-gray-200 rounded-md px-3 py-2 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none" value="{{ old('landmark') }}">
                            @error('landmark') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-900 mb-1.5">City</label>
                                <input type="text" name="city" class="w-full border border-gray-200 rounded-md px-3 py-2 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none" value="{{ old('city') }}" required>
                                @error('city') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-900 mb-1.5">State</label>
                                <input type="text" name="state" class="w-full border border-gray-200 rounded-md px-3 py-2 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none" value="{{ old('state') }}" required>
                                @error('state') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-end">
                            <div>
                                <label class="block text-xs font-bold text-gray-900 mb-1.5">PIN Code</label>
                                <input type="text" name="pin_code" class="w-full border border-gray-200 rounded-md px-3 py-2 text-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 outline-none" value="{{ old('pin_code') }}" required>
                                @error('pin_code') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                            <div class="flex items-center pb-2">
                                <input type="checkbox" name="is_default" value="1" id="default_address" class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500" checked>
                                <label for="default_address" class="ml-2 ms-2 text-sm font-bold text-gray-900">Make default</label>
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="bg-[#1464C0] hover:bg-[#10519c] text-white font-medium py-2 px-5 rounded-md text-sm transition">
                                Save Address
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
