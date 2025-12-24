<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 bg-gray-50 flex flex-col min-h-screen">
    <header class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="group flex items-center gap-2">
                        <div class="bg-blue-600 text-white p-1.5 rounded-lg group-hover:bg-blue-700 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        </div>
                        <span class="text-xl font-bold text-gray-800 tracking-tight group-hover:text-blue-600 transition">UMKM Local</span>
                    </a>
                </div>

                <!-- Desktop Nav -->
                <div class="hidden sm:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-sm font-medium text-gray-600 hover:text-blue-600 transition {{ request()->routeIs('home') ? 'text-blue-600' : '' }}">Home</a>
                    <a href="{{ route('products.index') }}" class="text-sm font-medium text-gray-600 hover:text-blue-600 transition {{ request()->routeIs('products.*') ? 'text-blue-600' : '' }}">Products</a>
                </div>

                <!-- Auth Buttons -->
                <div class="hidden sm:flex items-center space-x-4">
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-blue-600 transition">Dashboard</a>
                        @else
                            <a href="{{ route('umkm.dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-blue-600 transition">Dashboard</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 border border-blue-100 text-blue-600 rounded-lg text-sm font-semibold hover:bg-blue-50 transition">Log Out</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-blue-600 transition">Log in</a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 bg-blue-600 text-white rounded-full text-sm font-semibold hover:bg-blue-700 shadow-lg shadow-blue-600/20 transition transform hover:-translate-y-0.5">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-gray-200 mt-auto">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="text-center md:text-left">
                    <div class="flex items-center justify-center md:justify-start gap-2 mb-2">
                        <div class="bg-blue-600 text-white p-1 rounded">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        </div>
                        <span class="font-bold text-gray-800">UMKM Local</span>
                    </div>
                    <p class="text-sm text-gray-500">Supporting local businesses, one click at a time.</p>
                </div>
                <div class="flex space-x-6 text-sm text-gray-500">
                    <a href="#" class="hover:text-blue-600 transition">About</a>
                    <a href="#" class="hover:text-blue-600 transition">Privacy</a>
                    <a href="#" class="hover:text-blue-600 transition">Terms</a>
                    <a href="#" class="hover:text-blue-600 transition">Contact</a>
                </div>
            </div>
            <div class="mt-8 border-t border-gray-100 pt-8 text-center text-xs text-gray-400">
                &copy; {{ date('Y') }} UMKM Local Inc. All rights reserved.
            </div>
        </div>
    </footer>
</body>
</html>
