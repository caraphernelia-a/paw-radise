@extends('layouts.public')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-8">My Cart</h1>

@if(empty($cart))
    <div class="bg-white rounded-lg shadow p-8 text-center">
        <p class="text-gray-500 mb-6">Your cart is empty.</p>
        <div class="flex justify-center space-x-4">
            <a href="{{ route('public.adoption') }}" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded transition">Adopt a Cat</a>
            <a href="{{ route('public.shop') }}" class="px-6 py-2 bg-gray-800 hover:bg-gray-700 text-white font-semibold rounded transition">Shop Products</a>
        </div>
    </div>
@else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left: Items List -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white shadow rounded-lg p-6">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @php $subtotal = 0; @endphp
                        @foreach($cart as $key => $item)
                            @php 
                                $itemTotal = $item['price'] * $item['quantity']; 
                                $subtotal += $itemTotal;
                            @endphp
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <div class="flex items-center space-x-3">
                                        @if($item['image'])
                                            <img src="{{ Str::contains($item['image'], '/') ? asset('storage/' . $item['image']) : asset('images/' . $item['image']) }}" class="w-12 h-12 object-cover rounded-lg" onerror="this.onerror=null; this.src='https://placehold.co/150x150';">
                                        @else
                                            <div class="w-12 h-12 rounded-lg bg-gray-200 flex items-center justify-center text-xs text-gray-500">?</div>
                                        @endif
                                        <div>
                                            <p class="font-bold text-gray-800">{{ $item['name'] }}</p>
                                            <p class="text-xs text-gray-400 capitalize">{{ $item['type'] === 'cat' ? 'Cat Adoption' : 'Product' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $item['type'] === 'cat' ? 'Free' : 'Rp' . number_format($item['price'], 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if($item['type'] === 'product')
                                        <!-- Update Qty Form -->
                                        <form action="{{ route('public.cart.update') }}" method="POST" class="flex items-center space-x-2">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $item['id'] }}">
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="w-16 px-2 py-1 border border-gray-300 rounded text-center text-sm focus:outline-none focus:ring-1 focus:ring-blue-500">
                                            <button type="submit" class="px-2 py-1 bg-gray-200 text-gray-700 text-xs font-semibold rounded hover:bg-gray-300 transition">Update</button>
                                        </form>
                                    @else
                                        <!-- Cat is always qty 1 -->
                                        1
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">
                                    {{ $item['type'] === 'cat' ? 'Free' : 'Rp' . number_format($itemTotal, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <form action="{{ route('public.cart.remove') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $item['id'] }}">
                                        <input type="hidden" name="type" value="{{ $item['type'] }}">
                                        <button type="submit" class="text-red-600 hover:text-red-900 font-bold">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right: Order Summary -->
        <div class="space-y-6">
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-4">Order Summary</h2>
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Total Items</span>
                        <span class="font-medium text-gray-800">{{ count($cart) }}</span>
                    </div>
                    <hr class="border-gray-200">
                    <div class="flex justify-between text-base font-bold">
                        <span class="text-gray-800">Subtotal</span>
                        <span class="text-blue-600">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="pt-4">
                        <a href="{{ route('public.checkout') }}" class="block w-full text-center py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded shadow transition text-sm">
                            Proceed to Checkout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
