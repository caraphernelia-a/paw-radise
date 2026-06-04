@extends('layouts.admin')

@section('title', 'Add New Cat')

@section('content')
<div class="max-w-2xl bg-white shadow rounded-lg p-6">
    <div class="mb-4">
        <a href="{{ route('admin.cats.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">&larr; Back to Catalog</a>
    </div>

    <form action="{{ route('admin.cats.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="space-y-6">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Cat Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
            </div>

            <div>
                <label for="age" class="block text-sm font-medium text-gray-700">Age (e.g. 1 Year, 6 Months)</label>
                <input type="text" name="age" id="age" value="{{ old('age') }}" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
            </div>

            <div>
                <label for="gender" class="block text-sm font-medium text-gray-700">Gender</label>
                <select name="gender" id="gender" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                    <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" id="status" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                    <option value="Ready" {{ old('status') === 'Ready' ? 'selected' : '' }}>Ready</option>
                    <option value="Adopted" {{ old('status') === 'Adopted' ? 'selected' : '' }}>Adopted</option>
                </select>
            </div>

            <div>
                <label for="image" class="block text-sm font-medium text-gray-700">Cat Image</label>
                <input type="file" name="image" id="image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>

            <div class="pt-4 border-t border-gray-200">
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded shadow transition text-sm">
                    Save Cat
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
