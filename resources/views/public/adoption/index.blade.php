@extends('layouts.public')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Cat Adoption Catalog</h1>
        <p class="text-gray-500">Find your new furry best friend today.</p>
    </div>
    <!-- Search Form -->
    <form action="{{ route('public.adoption') }}" method="GET" class="flex gap-2 w-full md:w-auto">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search cats by name..." class="px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm w-full md:w-64">
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded hover:bg-blue-700 transition">Search</button>
        @if($search)
            <a href="{{ route('public.adoption') }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-semibold rounded hover:bg-gray-300 transition">Reset</a>
        @endif
    </form>
</div>

<!-- Cat Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 mb-8">
    @forelse($cats as $cat)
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
                    <button type="submit" class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded transition">Adopt Me</button>
                </form>
            </div>
        </div>
    @empty
        <p class="text-gray-500 col-span-4 text-center py-12">No cats found matching "{{ $search }}".</p>
    @endforelse
</div>

<!-- Pagination -->
<div>
    {{ $cats->appends(['search' => $search])->links() }}
</div>
@endsection
