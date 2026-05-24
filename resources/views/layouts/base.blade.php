<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Antrian Lobby')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-indigo-900 shadow-lg">
        <div class="max-w-full mx-auto px-6 sm:px-8 lg:px-10">
            <div class="flex justify-between items-center h-20">
                <!-- Logo / Title -->
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-white">🏫 Sistem Antrian Lobby</h1>
                </div>

                <!-- User Menu -->
                <div class="flex items-center space-x-6">
                    @auth
                        <div class="text-sm">
                            <p class="text-white font-medium">{{ auth()->user()->name }}</p>
                            <p class="text-indigo-200 text-xs">{{ ucfirst(auth()->user()->role) }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="inline" style="display: inline;">
                            @csrf
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg text-sm font-bold transition duration-200 shadow-md">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg text-sm font-bold transition duration-200 shadow-md">
                            Masuk
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    @yield('content')
</body>
</html>
