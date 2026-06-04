@extends('layouts.admin')

@section('title', 'Edit Cat: ' . $cat->name)

@section('content')
<div class="max-w-2xl bg-white shadow rounded-lg p-6">
    <div class="mb-4">
        <a href="{{ route('admin.cats.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">&larr; Back to Catalog</a>
    </div>

    <form action="{{ route('admin.cats.update', $cat->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Cat Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $cat->name) }}" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
            </div>

            <div>
                <label for="age" class="block text-sm font-medium text-gray-700">Age</label>
                <input type="text" name="age" id="age" value="{{ old('age', $cat->age) }}" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
            </div>

            <div>
                <label for="gender" class="block text-sm font-medium text-gray-700">Gender</label>
                <select name="gender" id="gender" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                    <option value="Male" {{ old('gender', $cat->gender) === 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender', $cat->gender) === 'Female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" id="status" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                    <option value="Ready" {{ old('status', $cat->status) === 'Ready' ? 'selected' : '' }}>Ready</option>
                    <option value="Adopted" {{ old('status', $cat->status) === 'Adopted' ? 'selected' : '' }}>Adopted</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Current Image</label>
                @if($cat->image)
                    <img src="{{ Str::contains($cat->image, '/') ? asset('storage/' . $cat->image) : asset('images/' . $cat->image) }}" alt="{{ $cat->name }}" class="w-32 h-32 object-cover rounded-lg mb-4" onerror="this.onerror=null; this.src='https://placehold.co/150x150';">
                @else
                    <p class="text-sm text-gray-500 mb-4">No current image.</p>
                @endif

                <label for="image" class="block text-sm font-medium text-gray-700">Update Image</label>
                <input type="file" name="image" id="image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>

            <div class="pt-4 border-t border-gray-200">
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded shadow transition text-sm">
                    Update Cat
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
