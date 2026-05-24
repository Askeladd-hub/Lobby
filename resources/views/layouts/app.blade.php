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
    <div class="flex h-screen bg-gray-100">
        <!-- Sidebar -->
        <div class="w-64 bg-indigo-900 text-white">
            <div class="p-6">
                <h1 class="text-2xl font-bold">Antrian Lobby</h1>
                <p class="text-indigo-300 text-sm mt-1">Sistem Manajemen Antrian</p>
            </div>

            <nav class="mt-6">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block px-6 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-700 border-l-4 border-yellow-400' : 'hover:bg-indigo-800' }}">
                            📊 Dashboard
                        </a>
                        <a href="{{ route('operator.dashboard') }}" class="block px-6 py-3 {{ request()->routeIs('operator.dashboard') ? 'bg-indigo-700 border-l-4 border-yellow-400' : 'hover:bg-indigo-800' }}">
                            🎟️ Terima Antrian
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="block px-6 py-3 {{ request()->routeIs('admin.users.*') ? 'bg-indigo-700 border-l-4 border-yellow-400' : 'hover:bg-indigo-800' }}">
                            👥 Kelola User
                        </a>
                        <a href="{{ route('admin.services.index') }}" class="block px-6 py-3 {{ request()->routeIs('admin.services.*') ? 'bg-indigo-700 border-l-4 border-yellow-400' : 'hover:bg-indigo-800' }}">
                            🏢 Kelola Layanan
                        </a>
                        <a href="{{ route('admin.queues.index') }}" class="block px-6 py-3 {{ request()->routeIs('admin.queues.*') ? 'bg-indigo-700 border-l-4 border-yellow-400' : 'hover:bg-indigo-800' }}">
                            📋 Kelola Antrian
                        </a>
                    @endif

                    <hr class="my-4 border-indigo-700">

                    <div class="px-6 py-3 text-sm text-indigo-300">
                        👤 {{ auth()->user()->name }}<br>
                        <span class="text-xs text-indigo-400">({{ ucfirst(auth()->user()->role) }})</span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="px-6 py-3">
                        @csrf
                        <button type="submit" class="text-red-400 hover:text-red-300 text-sm">Logout</button>
                    </form>
                @endauth
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-auto">
            <!-- Header -->
            <div class="bg-white border-b">
                <div class="px-8 py-6">
                    <h2 class="text-2xl font-bold text-gray-900">@yield('page_title', 'Dashboard')</h2>
                </div>
            </div>

            <!-- Messages -->
            @if($errors->any())
                <div class="mx-8 mt-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <strong>Error!</strong>
                    <ul class="mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="mx-8 mt-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded" x-data="{ show: true }" x-show="show" @click.away="show = false">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mx-8 mt-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded" x-data="{ show: true }" x-show="show" @click.away="show = false">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Content -->
            <div class="p-8">
                @yield('content')
            </div>
        </div>
    </div>

    @yield('scripts')
</body>
</html>
