<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawradise!</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans leading-normal tracking-normal">

    <!-- Navbar -->
    <nav class="bg-white shadow">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex space-x-7">
                    <div>
                        <a href="{{ route('public.home') }}" class="flex items-center py-4 px-2">
                            <span class="font-bold text-gray-800 text-lg">Pawradise!</span>
                        </a>
                    </div>
                    <!-- Navigation Menu -->
                    <div class="hidden md:flex items-center space-x-4">
                        <a href="{{ route('public.home') }}" class="py-4 px-2 text-gray-600 hover:text-blue-500 font-semibold transition {{ request()->routeIs('public.home') ? 'text-blue-500 border-b-2 border-blue-500' : '' }}">Home</a>
                        <a href="{{ route('public.adoption') }}" class="py-4 px-2 text-gray-600 hover:text-blue-500 font-semibold transition {{ request()->routeIs('public.adoption') ? 'text-blue-500 border-b-2 border-blue-500' : '' }}">Adoption</a>
                        <a href="{{ route('public.shop') }}" class="py-4 px-2 text-gray-600 hover:text-blue-500 font-semibold transition {{ request()->routeIs('public.shop') ? 'text-blue-500 border-b-2 border-blue-500' : '' }}">Pet Shop</a>
                    </div>
                </div>
                <!-- Right Side (Cart & Auth) -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('public.cart') }}" class="relative py-2 px-3 bg-gray-100 hover:bg-gray-200 rounded-full text-gray-700 text-sm font-semibold transition">
                        Cart 
                        @php $cartCount = count(session('cart', [])); @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 bg-blue-500 text-white rounded-full text-xs w-5 h-5 flex items-center justify-center font-bold">{{ $cartCount }}</span>
                        @endif
                    </a>

                    @guest
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-600 hover:text-blue-500 transition">Login</a>
                        <a href="{{ route('register') }}" class="py-2 px-3 bg-blue-600 hover:bg-blue-700 text-white rounded text-sm font-semibold transition">Register</a>
                    @else
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-gray-600 hover:text-blue-500 transition">Admin Panel</a>
                        @endif
                        <a href="{{ route('public.orders') }}" class="text-sm font-semibold text-gray-600 hover:text-blue-500 transition {{ request()->routeIs('public.orders') ? 'text-blue-500' : '' }}">My Orders</a>
                        <span class="text-sm text-gray-500 font-medium">{{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="py-2 px-3 bg-gray-800 hover:bg-gray-700 text-white rounded text-sm font-semibold transition">Logout</button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 py-8 min-h-screen">
        <!-- Flash Messages -->
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm" role="alert">
                <p class="font-bold">Success</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm" role="alert">
                <p class="font-bold">Error</p>
                <p>{{ session('error') }}</p>
            </div>
        @endif

        @if (session('info'))
            <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 rounded shadow-sm" role="alert">
                <p class="font-bold">Info</p>
                <p>{{ session('info') }}</p>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t mt-12 py-6 text-center text-sm text-gray-500">
        <p>&copy; {{ date('Y') }} Pawradise! Because Every Cat Matters.</p>
    </footer>

</body>
</html>
