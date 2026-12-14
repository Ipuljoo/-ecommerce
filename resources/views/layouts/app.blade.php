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
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            <!-- Navigasi Utama -->
            <nav class="bg-white border-b border-gray-200 shadow-sm">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16 items-center">
                        <!-- Menu Kiri -->
                        <div class="flex items-center space-x-8">
                            <a href="{{ route('dashboard') }}" class="font-bold text-lg text-gray-800">
                                E-Commerce
                            </a>
                            <a href="{{ route('dashboard') }}" class="text-sm font-medium text-gray-700 hover:text-indigo-600">
                                Dashboard
                            </a>
                            <a href="{{ route('categories.index') }}" class="text-sm font-medium text-gray-700 hover:text-indigo-600">
                                Kategori
                            </a>
                            <a href="{{ route('products.index') }}" class="text-sm font-medium text-gray-700 hover:text-indigo-600">
                                Produk
                            </a>
                        </div>

                        <!-- Menu Kanan: Nama Pengguna & Tombol Logout -->
                        @auth
                        <div class="flex items-center space-x-4">
                            <span class="text-sm text-gray-700">
                                Halo, <strong>{{ Auth::user()->name }}</strong>
                            </span>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 bg-red-600 text-white text-sm font-medium rounded hover:bg-red-700">
                                    Logout
                                </button>
                            </form>
                        </div>
                        @endauth
                    </div>
                </div>
            </nav>

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </body>
</html>