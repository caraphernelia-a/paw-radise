@extends('layouts.public')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Pet Essentials Shop</h1>
        <p class="text-gray-500">Premium food, toys, litter boxes, and accessories.</p>
    </div>
    <!-- Search Form -->
    <form action="{{ route('public.shop') }}" method="GET" class="flex gap-2 w-full md:w-auto">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search products..." class="px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm w-full md:w-64">
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded hover:bg-blue-700 transition">Search</button>
        @if($search)
            <a href="{{ route('public.shop') }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-semibold rounded hover:bg-gray-300 transition">Reset</a>
        @endif
    </form>
</div>

<!-- Product Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 mb-8">
    @forelse($products as $product)
        <div class="bg-white rounded-lg shadow overflow-hidden flex flex-col">
            <div class="w-full aspect-square bg-gray-200 overflow-hidden">
                <img src="{{ Str::contains($product->image, '/') ? asset('storage/' . $product->image) : asset('images/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover" onerror="this.onerror=null; this.src='https://placehold.co/300x300';">
            </div>
            <div class="p-4 flex-1 flex flex-col justify-between">
                <div>
                    <h3 class="font-bold text-gray-800 mb-1">{{ $product->name }}</h3>
                    <p class="text-sm text-gray-500 mb-4">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                </div>
                <form action="{{ route('public.cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $product->id }}">
                    <input type="hidden" name="type" value="product">
                    <button type="submit" class="w-full py-2 bg-gray-800 hover:bg-gray-700 text-white text-sm font-bold rounded transition">Add to Cart</button>
                </form>
            </div>
        </div>
    @empty
        <p class="text-gray-500 col-span-4 text-center py-12">No products found matching "{{ $search }}".</p>
    @endforelse
</div>

<!-- Pagination -->
<div>
    {{ $products->appends(['search' => $search])->links() }}
</div>
@endsection
