@extends('layouts.public')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-8">My Orders</h1>

@if($orders->isEmpty())
    <div class="bg-white rounded-lg shadow p-8 text-center">
        <p class="text-gray-500 mb-6">You haven't placed any orders or adoption requests yet.</p>
        <div class="flex justify-center space-x-4">
            <a href="{{ route('public.adoption') }}" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded transition text-sm">Adopt a Cat</a>
            <a href="{{ route('public.shop') }}" class="px-6 py-2 bg-gray-800 hover:bg-gray-700 text-white font-semibold rounded transition text-sm">Shop Products</a>
        </div>
    </div>
@else
    <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order Code</th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Items</th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Amount</th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($orders as $order)
                        <tr>
                            <!-- Order Code -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                {{ $order->order_code }}
                            </td>
                            
                            <!-- Date -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $order->created_at->format('d M Y H:i') }}
                            </td>
                            
                            <!-- Items Summary -->
                            <td class="px-6 py-4 text-sm text-gray-900">
                                <div class="max-w-xs truncate">
                                    @php
                                        $itemList = [];
                                        foreach($order->items as $item) {
                                            if($item->product_id && $item->product) {
                                                $itemList[] = $item->product->name . ' (x' . $item->quantity . ')';
                                            } elseif($item->cat_id && $item->cat) {
                                                $itemList[] = 'Adopt: ' . $item->cat->name;
                                            }
                                        }
                                        echo implode(', ', $itemList);
                                    @endphp
                                </div>
                            </td>
                            
                            <!-- Total Amount -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                @if($order->total_amount > 0)
                                    Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                @else
                                    <span class="text-green-600 font-medium">Free (Adoption)</span>
                                @endif
                            </td>
                            
                            <!-- Status -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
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
                            </td>
                            
                            <!-- Action -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center space-x-3">
                                    <a href="{{ route('public.invoice', $order->order_code) }}" class="text-blue-600 hover:text-blue-900 font-bold transition">View Details</a>
                                    @if($order->status === 'Pending' && $order->total_amount > 0)
                                        <a href="{{ route('public.payment', $order->order_code) }}" class="text-yellow-600 hover:text-yellow-900 font-bold transition">Pay Now</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($orders->hasPages())
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endif
@endsection
