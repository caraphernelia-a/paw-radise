<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawradise! Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">

    <div class="flex flex-col md:flex-row min-h-screen">
        <!-- Sidebar -->
        <div class="bg-gray-900 text-gray-100 w-full md:w-64 flex-shrink-0">
            <div class="p-6 flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="text-white text-lg font-bold">Pawradise! Admin</a>
            </div>
            <nav class="px-4 py-2">
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 mt-2 text-sm font-semibold rounded hover:bg-gray-800 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:text-white' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.orders.index') }}" class="block px-4 py-2 mt-2 text-sm font-semibold rounded hover:bg-gray-800 {{ request()->routeIs('admin.orders.*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:text-white' }}">
                    Orders
                </a>
                <a href="{{ route('admin.cats.index') }}" class="block px-4 py-2 mt-2 text-sm font-semibold rounded hover:bg-gray-800 {{ request()->routeIs('admin.cats.*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:text-white' }}">
                    Cats Catalog
                </a>
                <a href="{{ route('admin.products.index') }}" class="block px-4 py-2 mt-2 text-sm font-semibold rounded hover:bg-gray-800 {{ request()->routeIs('admin.products.*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:text-white' }}">
                    Products
                </a>
                
                <form action="{{ route('logout') }}" method="POST" class="mt-8 pt-4 border-t border-gray-800">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-sm font-semibold text-red-400 hover:bg-gray-800 hover:text-red-300 rounded transition">
                        Logout
                    </button>
                </form>
            </nav>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow px-6 py-4 flex items-center justify-between">
                <h1 class="text-xl font-bold text-gray-800">
                    @yield('title', 'Admin Panel')
                </h1>
                <div class="flex items-center space-x-2">
                    <span class="text-sm font-medium text-gray-600">Admin</span>
                    <div class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center font-bold text-gray-700">A</div>
                </div>
            </header>

            <!-- Main view content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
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

                @if ($errors->any())
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
                        <p class="font-bold">Please correct the following errors:</p>
                        <ul class="list-disc pl-5 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>
