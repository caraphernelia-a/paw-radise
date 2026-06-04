@extends('layouts.public')

@section('content')
<div class="max-w-md mx-auto bg-white shadow rounded-lg p-6 text-center">
    <h1 class="text-2xl font-bold text-gray-800 mb-2">Complete Payment</h1>
    <p class="text-sm text-gray-500 mb-6">Scan the QR code below to complete your order.</p>

    <!-- Payment Details -->
    <div class="bg-gray-50 rounded p-4 mb-6 space-y-2 text-left">
        <div class="flex justify-between text-sm">
            <span class="text-gray-500">Order Code</span>
            <span class="font-bold text-gray-800">{{ $order->order_code }}</span>
        </div>
        <div class="flex justify-between text-sm">
            <span class="text-gray-500">Total Amount</span>
            <span class="font-bold text-blue-600">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between text-sm">
            <span class="text-gray-500">Payment Method</span>
            <span class="font-bold text-gray-800">{{ $order->payment_method }}</span>
        </div>
    </div>

    @if($order->customer_notes)
        <div class="bg-gray-50 rounded p-4 mb-6 text-left">
            <span class="block text-xs font-semibold text-gray-500 uppercase mb-1">Your Notes</span>
            <p class="text-sm text-gray-800">{{ $order->customer_notes }}</p>
        </div>
    @endif

    @if($order->total_amount > 0)
        <!-- QR Code Placeholder -->
        <div class="border border-gray-200 rounded-lg p-6 mb-6 flex flex-col items-center justify-center bg-gray-50">
            <div class="bg-blue-600 text-white font-bold px-4 py-1.5 rounded-full mb-4 text-xs tracking-wide">QRIS SYSTEM</div>
            <div class="w-64 h-64 border border-gray-200 rounded-lg overflow-hidden bg-white shadow-sm flex items-center justify-center">
                <img src="{{ asset('images/qris_placeholder.png') }}" class="w-full h-full object-contain" alt="QRIS Code">
            </div>
            <p class="text-xs text-gray-500 mt-4 font-medium">Scan QR code using GoPay, OVO, Dana, LinkAja, or Mobile Banking</p>
            <p class="text-[11px] text-gray-400 mt-1">Valid for 15:00 minutes</p>
        </div>
    @else
        <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 mb-6 bg-gray-50 flex items-center justify-center">
            <p class="text-sm font-semibold text-green-600">This is a free adoption request. No payment needed!</p>
        </div>
    @endif

    <form action="{{ route('public.payment.confirm', $order->order_code) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        
        @if($order->total_amount > 0)
            @if($order->payment_proof)
                <div class="text-left bg-green-50 border border-green-200 rounded-lg p-4">
                    <span class="block text-xs font-semibold text-green-700 uppercase mb-2">Uploaded Payment Proof</span>
                    <div class="border rounded-lg p-2 bg-white flex items-center justify-center">
                        <img src="{{ asset('storage/' . $order->payment_proof) }}" class="max-h-64 object-contain rounded-lg" alt="Payment Proof">
                    </div>
                    <p class="text-xs text-green-600 font-semibold mt-2 text-center">✓ Payment proof uploaded. Awaiting admin verification.</p>
                </div>
            @endif

            <div class="text-left">
                <label for="payment_proof" class="block text-sm font-semibold text-gray-700 mb-2">
                    {{ $order->payment_proof ? 'Change / Re-upload Proof of Payment' : 'Upload Proof of Payment' }}
                </label>
                <input type="file" name="payment_proof" id="payment_proof" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" @if(!$order->payment_proof) required @endif>
                <p class="text-xs text-gray-400 mt-1">Image format (JPG, PNG, GIF), max 2MB.</p>
            </div>
        @endif

        <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded shadow transition text-sm">
            {{ $order->total_amount > 0 ? ($order->payment_proof ? 'Submit New Proof' : 'Upload Proof & Confirm') : 'Confirm Adoption Request' }}
        </button>
    </form>
</div>
@endsection
