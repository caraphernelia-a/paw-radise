@extends('layouts.public')

@section('content')

<!-- Hero Section -->
<div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-2xl p-10 md:p-16 mb-12 text-center shadow-lg">
    <h1 class="text-4xl md:text-6xl font-bold mb-4">
        Welcome to Pawradise 🐾
    </h1>

    <p class="text-lg md:text-xl max-w-3xl mx-auto mb-8">
        Pawradise adalah platform adopsi dan pet shop yang membantu
        kucing menemukan rumah yang penuh kasih serta menyediakan
        berbagai kebutuhan terbaik untuk sahabat berbulu Anda.
    </p>

    <div class="flex flex-col sm:flex-row justify-center gap-4">
        <a href="{{ route('public.adoption') }}"
           class="bg-white text-blue-600 px-6 py-3 rounded-lg font-bold hover:bg-gray-100 transition">
            Adopt a Cat
        </a>

        <a href="{{ route('public.shop') }}"
           class="bg-black text-white px-6 py-3 rounded-lg font-bold hover:bg-gray-800 transition">
            Visit Pet Shop
        </a>
    </div>
</div>

<!-- About Section -->
<div class="grid md:grid-cols-3 gap-6 mb-12">

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="font-bold text-lg mb-2">🐱 Loving Adoption</h3>
        <p class="text-gray-600">
            Membantu kucing menemukan keluarga yang tepat dan penuh kasih.
        </p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="font-bold text-lg mb-2">🩺 Healthy Cats</h3>
        <p class="text-gray-600">
            Kucing yang tersedia telah mendapatkan perawatan yang baik.
        </p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="font-bold text-lg mb-2">🛍️ Pet Supplies</h3>
        <p class="text-gray-600">
            Berbagai kebutuhan hewan peliharaan tersedia dengan harga terjangkau.
        </p>
    </div>

</div>

<!-- Featured Cats -->
<div class="mb-12">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Featured Cats</h2>
        <a href="{{ route('public.adoption') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">View All &rarr;</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        @forelse($featuredCats as $cat)
            <div class="bg-white rounded-lg shadow overflow-hidden flex flex-col">
                <div class="w-full aspect-[4/3] bg-gray-200 overflow-hidden">
                    <img src="{{ Str::contains($cat->image, '/') ? asset('storage/' . $cat->image) : asset('images/' . $cat->image) }}" alt="{{ $cat->name }}" class="w-full h-full object-cover" onerror="this.onerror=null; this.src='https://placehold.co/400x300';">
                </div>
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-gray-800 text-lg mb-1">{{ $cat->name }}</h3>
                        <p class="text-sm text-gray-500 mb-4">{{ $cat->age }} &bull; {{ $cat->gender }}</p>
                    </div>
                    <form action="{{ route('public.cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" value="{{ $cat->id }}">
                        <input type="hidden" name="type" value="cat">
                        <button type="submit" class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded transition">
                            Adopt Me
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-gray-500 col-span-4">No cats available right now.</p>
        @endforelse
    </div>
</div>

<!-- Featured Products -->
<div>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Featured Products</h2>
        <a href="{{ route('public.shop') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">View All &rarr;</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        @forelse($featuredProducts as $product)
            <div class="bg-white rounded-lg shadow overflow-hidden flex flex-col">
                <div class="w-full aspect-square bg-gray-200 overflow-hidden">
                    <img src="{{ Str::contains($product->image, '/') ? asset('storage/' . $product->image) : asset('images/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover" onerror="this.onerror=null; this.src='https://placehold.co/300x300';">
                </div>
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-gray-800 mb-1">{{ $product->name }}</h3>
                        <p class="text-sm text-gray-500 mb-4">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </p>
                    </div>
                    <form action="{{ route('public.cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" value="{{ $product->id }}">
                        <input type="hidden" name="type" value="product">
                        <button type="submit" class="w-full py-2 bg-gray-800 hover:bg-gray-700 text-white text-sm font-bold rounded transition">
                            Add to Cart
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-gray-500 col-span-4">No products available right now.</p>
        @endforelse
    </div>
</div>

@endsection