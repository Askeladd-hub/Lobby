@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('page_title', '📊 Dashboard Admin')

@section('content')
<!-- Statistics Cards -->
<div class="grid grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-600">
        <div class="text-gray-600 text-sm font-semibold mb-2">Total Antrian Hari Ini</div>
        <div class="text-4xl font-bold text-blue-600">{{ $totalQueueToday }}</div>
        <p class="text-gray-500 text-xs mt-2">📅 Hari ini</p>
    </div>

    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-600">
        <div class="text-gray-600 text-sm font-semibold mb-2">Sudah Dilayani</div>
        <div class="text-4xl font-bold text-green-600">{{ $servedToday }}</div>
        <p class="text-gray-500 text-xs mt-2">✓ Selesai</p>
    </div>

    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-orange-600">
        <div class="text-gray-600 text-sm font-semibold mb-2">Masih Menunggu</div>
        <div class="text-4xl font-bold text-orange-600">{{ $waitingToday }}</div>
        <p class="text-gray-500 text-xs mt-2">⏳ Antrian</p>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-2 gap-6 mb-8">
    <!-- By Service -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">📊 Antrian Per Layanan</h3>
        @if($queueByService->count() > 0)
            <div class="space-y-3">
                @foreach($queueByService as $item)
                    <div class="flex justify-between items-center">
                        <span class="text-gray-700">{{ $item['service'] }}</span>
                        <div class="flex items-center gap-2">
                            <div class="bg-indigo-600 h-6 rounded" style="width: {{ ($item['total'] / $totalQueueToday * 100) }}%"></div>
                            <span class="font-bold text-gray-900 min-w-8 text-right">{{ $item['total'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 text-sm">Belum ada data</p>
        @endif
    </div>

    <!-- By Operator -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">👤 Antrian Per Operator</h3>
        @if($queueByOperator->count() > 0)
            <div class="space-y-3">
                @foreach($queueByOperator as $item)
                    <div class="flex justify-between items-center">
                        <span class="text-gray-700">{{ $item['operator'] }}</span>
                        <div class="flex items-center gap-2">
                            <div class="bg-green-600 h-6 rounded" style="width: {{ ($item['total'] / $totalQueueToday * 100) }}%"></div>
                            <span class="font-bold text-gray-900 min-w-8 text-right">{{ $item['total'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 text-sm">Belum ada data</p>
        @endif
    </div>
</div>

<!-- Management Shortcuts -->
<div class="grid grid-cols-4 gap-4">
    <a href="{{ route('operator.dashboard') }}" class="bg-gradient-to-br from-red-500 to-red-600 text-white rounded-lg shadow p-6 hover:shadow-lg transition duration-200">
        <div class="text-3xl mb-2">🎟️</div>
        <div class="font-bold">Terima Antrian</div>
        <p class="text-xs text-red-100 mt-1">Panggil & Layani Antrian</p>
    </a>

    <a href="{{ route('admin.users.index') }}" class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-lg shadow p-6 hover:shadow-lg transition duration-200">
        <div class="text-3xl mb-2">👥</div>
        <div class="font-bold">Kelola User</div>
        <p class="text-xs text-purple-100 mt-1">Tambah & Edit User</p>
    </a>

    <a href="{{ route('admin.services.index') }}" class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-lg shadow p-6 hover:shadow-lg transition duration-200">
        <div class="text-3xl mb-2">🏢</div>
        <div class="font-bold">Kelola Layanan</div>
        <p class="text-xs text-blue-100 mt-1">Tambah & Edit Layanan</p>
    </a>

    <a href="{{ route('admin.queues.index') }}" class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-lg shadow p-6 hover:shadow-lg transition duration-200">
        <div class="text-3xl mb-2">📋</div>
        <div class="font-bold">Kelola Antrian</div>
        <p class="text-xs text-green-100 mt-1">Lihat & Filter Antrian</p>
    </a>
</div>
@endsection
