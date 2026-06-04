@extends('layouts.public')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow rounded-lg p-8">
    <div class="text-center mb-8 border-b pb-6">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-green-100 text-green-600 font-bold mb-4">✓</div>
        <h1 class="text-3xl font-bold text-gray-800">Thank You for Your Order!</h1>
        <p class="text-gray-500 mt-2">
            @if($order->total_amount > 0)
                We have received your payment. We will ship your order soon.
            @else
                Your adoption request has been received. We will contact you soon.
            @endif
        </p>
    </div>

    <!-- Order summary card -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 text-sm">
        <div>
            <h3 class="font-semibold text-gray-500 uppercase mb-2">Order Details</h3>
            <p class="text-gray-800"><span class="font-medium">Order ID:</span> {{ $order->order_code }}</p>
            <p class="text-gray-800"><span class="font-medium">Date:</span> {{ $order->created_at->format('d M Y H:i') }}</p>
            <p class="text-gray-800 flex items-center gap-2 mt-1">
                <span class="font-medium">Status:</span>
                @if($order->status === 'Paid')
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Paid / Verified</span>
                @elseif($order->status === 'Cancelled')
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Cancelled</span>
                @else
                    @if($order->payment_proof)
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Awaiting Verification</span>
                    @else
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Awaiting Payment</span>
                    @endif
                @endif
            </p>
            <p class="text-gray-800 mt-1"><span class="font-medium">Payment:</span> {{ $order->payment_method }}</p>
            @if($order->status === 'Pending' && $order->total_amount > 0)
                <div class="mt-3">
                    <a href="{{ route('public.payment', $order->order_code) }}" class="inline-block text-xs font-semibold text-blue-600 hover:text-blue-800 underline">
                        View QR Code / Upload Proof
                    </a>
                </div>
            @endif
        </div>
        <div>
            <h3 class="font-semibold text-gray-500 uppercase mb-2">Shipping To</h3>
            <p class="text-gray-800 font-bold">{{ $order->shipping_recipient }}</p>
            <p class="text-gray-800">{{ $order->shipping_phone }}</p>
            <p class="text-gray-800">{{ $order->shipping_address }}</p>
            <p class="text-gray-800">{{ $order->shipping_city }}, {{ $order->shipping_postal_code }}</p>
        </div>
    </div>

    <!-- Notes section -->
    @if($order->customer_notes || $order->admin_notes)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 border-t pt-6 text-sm">
            @if($order->customer_notes)
                <div>
                    <h4 class="font-semibold text-gray-500 uppercase mb-1">Your Notes</h4>
                    <p class="text-gray-700 bg-gray-50 p-3 rounded border border-gray-100">{{ $order->customer_notes }}</p>
                </div>
            @endif
            @if($order->admin_notes)
                <div>
                    <h4 class="font-semibold text-gray-500 uppercase mb-1">Pawradise Notes</h4>
                    <p class="text-gray-700 bg-blue-50 p-3 rounded border border-blue-100">{{ $order->admin_notes }}</p>
                </div>
            @endif
        </div>
    @endif

    <!-- Table details -->
    <div class="border rounded-lg overflow-hidden mb-8">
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
                            @if($item->product_id)
                                {{ $item->product->name }}
                            @elseif($item->cat_id)
                                Adopt: {{ $item->cat->name }}
                            @else
                                Unknown Item
                            @endif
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
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold">
                            Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Final Subtotal -->
    <div class="flex justify-between items-center text-lg font-bold border-t pt-6">
        <span class="text-gray-800">Total Paid</span>
        <span class="text-blue-600 text-xl">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
    </div>

    <div class="flex justify-center mt-8 gap-4">
        <a href="{{ route('public.home') }}" class="px-6 py-2 bg-gray-800 hover:bg-gray-700 text-white font-semibold rounded transition text-sm">Back to Home</a>
        <a href="{{ route('public.shop') }}" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded transition text-sm">Shop More</a>
    </div>
</div>
@endsection
