@extends('layouts.auth')

@section('content')
<div class="bg-white shadow rounded-lg p-8">
    <h1 class="text-2xl font-bold text-gray-800 text-center mb-6">Log In</h1>

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="space-y-6">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" id="password" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="remember" id="remember" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                <label for="remember" class="ml-2 block text-sm text-gray-900">Remember me</label>
            </div>

            <div>
                <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded shadow transition text-sm">
                    Log In
                </button>
            </div>
        </div>
    </form>

    <div class="mt-6 text-center text-sm text-gray-600">
        Don't have an account? 
        <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-500">Sign Up</a>
    </div>
</div>
@endsection
