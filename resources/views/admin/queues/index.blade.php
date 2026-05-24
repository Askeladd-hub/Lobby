@extends('layouts.app')

@section('title', 'Kelola Antrian')

@section('page_title', '📋 Kelola Antrian')

@section('content')
<!-- Filters & Actions -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <div class="grid grid-cols-4 gap-4">
        <form method="GET" action="{{ route('admin.queues.index') }}" class="col-span-3 grid grid-cols-3 gap-4">
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                <select id="status" name="status" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2" onchange="this.form.submit()">
                    <option value="">-- Semua Status --</option>
                    <option value="waiting" {{ request('status') === 'waiting' ? 'selected' : '' }}>Menunggu</option>
                    <option value="called" {{ request('status') === 'called' ? 'selected' : '' }}>Dipanggil</option>
                    <option value="served" {{ request('status') === 'served' ? 'selected' : '' }}>Dilayani</option>
                    <option value="skipped" {{ request('status') === 'skipped' ? 'selected' : '' }}>Di-skip</option>
                </select>
            </div>

            <div>
                <label for="service_id" class="block text-sm font-medium text-gray-700">Layanan</label>
                <select id="service_id" name="service_id" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2" onchange="this.form.submit()">
                    <option value="">-- Semua Layanan --</option>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}" {{ request('service_id') == $service->id ? 'selected' : '' }}>{{ $service->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="operator_id" class="block text-sm font-medium text-gray-700">Operator</label>
                <select id="operator_id" name="operator_id" class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2" onchange="this.form.submit()">
                    <option value="">-- Semua Operator --</option>
                    @foreach($operators as $operator)
                        <option value="{{ $operator->id }}" {{ request('operator_id') == $operator->id ? 'selected' : '' }}>{{ $operator->name }}</option>
                    @endforeach
                </select>
            </div>
        </form>

        <div class="flex items-end">
            <form method="POST" action="{{ route('admin.queues.reset') }}" onsubmit="return confirm('Yakin ingin me-reset semua antrian hari ini?');" class="w-full">
                @csrf
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                    🔄 Reset Antrian
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Table -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700">No. Antrian</th>
                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700">Nama</th>
                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700">Layanan</th>
                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700">Status</th>
                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700">Operator</th>
                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700">Waktu</th>
                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($queues as $queue)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-bold text-indigo-600">{{ $queue->queue_number }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                        {{ $queue->display_name }}
                        @if($queue->user)
                            <span class="text-xs text-green-600 ml-1">(User)</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $queue->service->name }}</td>
                    <td class="px-6 py-4 text-sm">
                        @if($queue->status === 'waiting')
                            <span class="px-3 py-1 text-xs font-bold bg-yellow-100 text-yellow-800 rounded-full">⏳ Menunggu</span>
                        @elseif($queue->status === 'called')
                            <span class="px-3 py-1 text-xs font-bold bg-blue-100 text-blue-800 rounded-full">📢 Dipanggil</span>
                        @elseif($queue->status === 'served')
                            <span class="px-3 py-1 text-xs font-bold bg-green-100 text-green-800 rounded-full">✓ Dilayani</span>
                        @else
                            <span class="px-3 py-1 text-xs font-bold bg-gray-100 text-gray-800 rounded-full">⊘ Di-skip</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $queue->operator->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $queue->updated_at->format('H:i') }}</td>
                    <td class="px-6 py-4 text-sm space-x-2">
                        @if($queue->status === 'waiting')
                            <form method="POST" action="{{ route('operator.callNext') }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1 rounded text-xs font-bold">
                                    Panggil
                                </button>
                            </form>
                        @elseif($queue->status === 'called')
                            <form method="POST" action="{{ route('operator.markServed') }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs font-bold">
                                    Selesai
                                </button>
                            </form>
                            <form method="POST" action="{{ route('operator.recall') }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs font-bold">
                                    Ulangi
                                </button>
                            </form>
                            <form method="POST" action="{{ route('operator.skip') }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs font-bold">
                                    Lewati
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-600">Belum ada antrian</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="mt-6">
    {{ $queues->links() }}
</div>
@endsection
