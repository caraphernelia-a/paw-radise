@extends('layouts.public')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-8">Checkout</h1>

<form action="{{ route('public.checkout.process') }}" method="POST">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left: Forms -->
        <div class="lg:col-span-2 space-y-6">
            <!-- 1. Customer Information -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-4">1. Customer Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="customer_name" class="block text-sm font-medium text-gray-700">Full Name</label>
                        <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label for="customer_phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                        <input type="text" name="customer_phone" id="customer_phone" value="{{ old('customer_phone') }}" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                    </div>
                </div>
            </div>

            <!-- 2. Shipping Address -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-4">2. Shipping Address</h2>
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="shipping_recipient" class="block text-sm font-medium text-gray-700">Recipient Name</label>
                            <input type="text" name="shipping_recipient" id="shipping_recipient" value="{{ old('shipping_recipient', auth()->user()->name) }}" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                        </div>
                        <div>
                            <label for="shipping_phone" class="block text-sm font-medium text-gray-700">Recipient Phone</label>
                            <input type="text" name="shipping_phone" id="shipping_phone" value="{{ old('shipping_phone') }}" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                        </div>
                    </div>
                    <div>
                        <label for="shipping_address" class="block text-sm font-medium text-gray-700">Full Address</label>
                        <textarea name="shipping_address" id="shipping_address" rows="3" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">{{ old('shipping_address') }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="shipping_city" class="block text-sm font-medium text-gray-700">City</label>
                            <input type="text" name="shipping_city" id="shipping_city" value="{{ old('shipping_city') }}" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                        </div>
                        <div>
                            <label for="shipping_postal_code" class="block text-sm font-medium text-gray-700">Postal Code</label>
                            <input type="text" name="shipping_postal_code" id="shipping_postal_code" value="{{ old('shipping_postal_code') }}" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Payment Method -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-4">3. Payment Method</h2>
                <div class="flex items-center space-x-4">
                    @php $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']); @endphp
                    @if($subtotal > 0)
                        <label class="flex items-center space-x-2">
                            <input type="radio" name="payment_method" value="QRIS" checked class="h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                            <span class="text-sm font-medium text-gray-700">QRIS</span>
                        </label>
                    @else
                        <label class="flex items-center space-x-2">
                            <input type="radio" name="payment_method" value="None" checked class="h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                            <span class="text-sm font-medium text-gray-700">Free Adoption</span>
                        </label>
                    @endif
                </div>
            </div>

            <!-- 4. Additional Notes -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-4">4. Additional Notes</h2>
                <div>
                    <label for="customer_notes" class="block text-sm font-medium text-gray-700">Notes (Optional)</label>
                    <textarea name="customer_notes" id="customer_notes" rows="3" placeholder="Any special requests or details..." class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">{{ old('customer_notes') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Right: Summary -->
        <div class="space-y-6">
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-4">Order Summary</h2>
                <div class="divide-y divide-gray-200">
                    @foreach($cart as $item)
                        <div class="py-3 flex justify-between text-sm">
                            <div>
                                <span class="font-bold text-gray-800">{{ $item['name'] }}</span>
                                <span class="text-gray-500">x{{ $item['quantity'] }}</span>
                            </div>
                            <span class="text-gray-600 font-semibold">
                                {{ $item['type'] === 'cat' ? 'Free' : 'Rp' . number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                    <div class="py-3 flex justify-between text-base font-bold">
                        <span class="text-gray-800">Total Payment</span>
                        <span class="text-blue-600">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="pt-4">
                    <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded shadow transition text-sm">
                        {{ $subtotal > 0 ? 'Proceed to Payment' : 'Submit Adoption Request' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
