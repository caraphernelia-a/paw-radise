@extends('layouts.admin')

@section('title', 'Order Details: ' . $order->order_code)

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">&larr; Back to Orders</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left 2 Cols: Order Items & Shipping Address -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Order Items -->
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Items Ordered</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($order->items as $item)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <div class="flex items-center space-x-3">
                                        @if($item->product_id)
                                            <!-- Product -->
                                            @if($item->product->image)
                                                <img src="{{ Str::contains($item->product->image, '/') ? asset('storage/' . $item->product->image) : asset('images/' . $item->product->image) }}" class="w-10 h-10 object-cover rounded-lg" onerror="this.onerror=null; this.src='https://placehold.co/150x150';">
                                            @else
                                                <div class="w-10 h-10 rounded-lg bg-gray-200 flex items-center justify-center text-xs text-gray-500">P</div>
                                            @endif
                                            <span>{{ $item->product->name }}</span>
                                        @elseif($item->cat_id)
                                            <!-- Cat Adoption -->
                                            @if($item->cat->image)
                                                <img src="{{ Str::contains($item->cat->image, '/') ? asset('storage/' . $item->cat->image) : asset('images/' . $item->cat->image) }}" class="w-10 h-10 object-cover rounded-lg" onerror="this.onerror=null; this.src='https://placehold.co/150x150';">
                                            @else
                                                <div class="w-10 h-10 rounded-lg bg-gray-200 flex items-center justify-center text-xs text-gray-500">C</div>
                                            @endif
                                            <span>Adopt: {{ $item->cat->name }}</span>
                                        @else
                                            <span class="text-red-500">Unknown Item</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $item->product_id ? 'Product' : 'Cat Adoption' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    Rp{{ number_format($item->price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $item->quantity }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">
                                    Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Shipping Details -->
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Shipping Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-xs text-gray-500 uppercase font-semibold">Recipient Name</p>
                    <p class="text-sm text-gray-800 font-medium">{{ $order->shipping_recipient }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase font-semibold">Phone Number</p>
                    <p class="text-sm text-gray-800 font-medium">{{ $order->shipping_phone }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-xs text-gray-500 uppercase font-semibold">Address</p>
                    <p class="text-sm text-gray-800 font-medium">{{ $order->shipping_address }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase font-semibold">City</p>
                    <p class="text-sm text-gray-800 font-medium">{{ $order->shipping_city }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase font-semibold">Postal Code</p>
                    <p class="text-sm text-gray-800 font-medium">{{ $order->shipping_postal_code }}</p>
                </div>
            </div>
        </div>

        <!-- Customer Notes -->
        @if($order->customer_notes)
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-4">Customer Notes</h2>
                <div class="bg-yellow-50 border border-yellow-200 rounded p-4 text-sm text-gray-700">
                    {{ $order->customer_notes }}
                </div>
            </div>
        @endif
    </div>

    <!-- Right 1 Col: Summary & Payment -->
    <div class="space-y-6">
        <!-- Order Summary Card -->
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Order Summary</h2>
            <div class="space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Order Code</span>
                    <span class="font-medium text-gray-800">{{ $order->order_code }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Order Date</span>
                    <span class="font-medium text-gray-800">{{ $order->created_at->format('d M Y H:i') }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Payment Method</span>
                    <span class="font-medium text-gray-800">{{ $order->payment_method }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Payment Status</span>
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                        {{ $order->status === 'Paid' ? 'bg-green-100 text-green-800' : ($order->status === 'Pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                        {{ $order->status }}
                    </span>
                </div>
                <hr class="border-gray-200">
                <div class="flex justify-between text-base font-bold">
                    <span class="text-gray-800">Total Payment</span>
                    <span class="text-blue-600">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Customer Details -->
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Customer Details</h2>
            <div class="space-y-3">
                <div>
                    <p class="text-xs text-gray-500 uppercase font-semibold">Customer Name</p>
                    <p class="text-sm text-gray-800 font-medium">{{ $order->customer_name }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase font-semibold">Contact Phone</p>
                    <p class="text-sm text-gray-800 font-medium">{{ $order->customer_phone }}</p>
                </div>
            </div>
        </div>

        <!-- Payment Verification -->
        @if($order->total_amount > 0)
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-4">Payment Verification</h2>
                @if($order->payment_proof)
                    <div class="space-y-4">
                        <p class="text-sm text-gray-600">Proof of payment uploaded by customer:</p>
                        <div class="border rounded-lg p-2 bg-gray-50 flex items-center justify-center">
                            <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="block group relative">
                                <img src="{{ asset('storage/' . $order->payment_proof) }}" class="max-h-64 object-contain rounded-lg hover:opacity-90 transition" alt="Payment Proof">
                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-25 flex items-center justify-center transition">
                                    <span class="text-white text-xs font-bold opacity-0 group-hover:opacity-100 bg-gray-900 bg-opacity-75 px-2 py-1 rounded-lg">View Fullscreen</span>
                                </div>
                            </a>
                        </div>
                    </div>
                @else
                    <div class="p-4 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded text-sm font-semibold text-center">
                        No payment proof uploaded yet.
                    </div>
                @endif
            </div>
        @endif

        <!-- Order Processing -->
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Order Actions</h2>
            <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="status" class="block text-sm font-semibold text-gray-700 mb-1">Set Order Status</label>
                    <select name="status" id="status" class="block w-full px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                        <option value="Pending" {{ $order->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Paid" {{ $order->status === 'Paid' ? 'selected' : '' }}>Paid / Verified</option>
                        <option value="Cancelled" {{ $order->status === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div>
                    <label for="admin_notes" class="block text-sm font-semibold text-gray-700 mb-1">Admin Notes</label>
                    <textarea name="admin_notes" id="admin_notes" rows="4" placeholder="Write processing notes (e.g. tracking number, rejection reason...)" class="block w-full px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">{{ old('admin_notes', $order->admin_notes) }}</textarea>
                </div>

                <button type="submit" class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded shadow transition text-sm">
                    Update Order
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
