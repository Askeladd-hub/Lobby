@extends('layouts.app')

@section('title', 'Terima Antrian')

@section('page_title', '🎟️ Terima Antrian')

@section('content')
<div x-data="operatorApp()" x-cloak>
    <!-- Statistics -->
    <div class="grid grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-600">
            <div class="text-gray-600 text-sm font-semibold mb-2">Total Hari Ini</div>
            <div class="text-4xl font-bold text-blue-600">{{ $totalToday }}</div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-600">
            <div class="text-gray-600 text-sm font-semibold mb-2">Sudah Dilayani</div>
            <div class="text-4xl font-bold text-green-600">{{ $servedToday }}</div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-orange-600">
            <div class="text-gray-600 text-sm font-semibold mb-2">Masih Menunggu</div>
            <div class="text-4xl font-bold text-orange-600">{{ $waitingToday }}</div>
        </div>
    </div>

    <!-- Control Panel -->
    <div class="grid grid-cols-2 gap-6 mb-8">
        <!-- Current Queue -->
        <div class="bg-white rounded-lg shadow p-8 border-2 border-indigo-600">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Antrian Saat Ini</h3>
            @if($currentQueue)
                <div class="text-center mb-6 p-6 bg-indigo-50 rounded-lg border-2 border-indigo-300">
                    <div class="text-5xl font-bold text-indigo-600 mb-2">{{ $currentQueue->queue_number }}</div>
                    <div class="text-xl font-semibold text-gray-900">{{ $currentQueue->display_name }}</div>
                    <div class="text-gray-600 mt-2">📍 {{ $currentQueue->service->name }}</div>
                </div>
            @else
                <div class="text-center p-6 bg-gray-50 rounded-lg text-gray-600">
                    Belum ada antrian yang dipanggil
                </div>
            @endif

            <div class="space-y-2">
                <button @click="callNext()" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded">
                    ➡️ Panggil Berikutnya
                </button>
                @if($currentQueue)
                    <button @click="recall()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded">
                        🔔 Ulangi Panggilan
                    </button>
                    <button @click="markServed()" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded">
                        ✓ Tandai Selesai
                    </button>
                    <button @click="skip()" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded">
                        ⊘ Lewati
                    </button>
                @endif
            </div>
        </div>

        <!-- Add Queue Form -->
        <div class="bg-white rounded-lg shadow p-8">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Tambah Antrian Manual</h3>
            <form method="POST" action="{{ route('operator.addQueue') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="guest_name" class="block text-sm font-medium text-gray-700">Nama Tamu</label>
                    <input id="guest_name" name="guest_name" type="text" required class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label for="service_id" class="block text-sm font-medium text-gray-700">Layanan</label>
                    <select id="service_id" name="service_id" required class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">-- Pilih Layanan --</option>
                        @foreach(\App\Models\Service::active()->get() as $service)
                            <option value="{{ $service->id }}">{{ $service->name }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded">
                    ➕ Tambah Antrian
                </button>
            </form>
        </div>
    </div>

    <!-- Queue List -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700">No</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700">Layanan</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($queues as $queue)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-bold text-indigo-600">{{ $queue->queue_number }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $queue->display_name }}</td>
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
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $queue->created_at->format('H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-600">Belum ada antrian hari ini</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Alert Message -->
    <div id="alertMessage" class="hidden fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg" x-show="showAlert" @click="showAlert = false">
        <span x-text="alertText"></span>
    </div>
</div>

<script>
    function operatorApp() {
        return {
            showAlert: false,
            alertText: '',

            showMessage(text) {
                this.alertText = text;
                this.showAlert = true;
                setTimeout(() => {
                    this.showAlert = false;
                }, 3000);
            },

            callNext() {
                fetch('{{ route("operator.callNext") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    },
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        this.showMessage('Antrian berikutnya dipanggil!');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        alert(data.message);
                    }
                });
            },

            recall() {
                fetch('{{ route("operator.recall") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    },
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        this.showMessage('Panggilan diulang!');
                    }
                });
            },

            markServed() {
                fetch('{{ route("operator.markServed") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    },
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        this.showMessage('Antrian ditandai selesai!');
                        setTimeout(() => location.reload(), 1000);
                    }
                });
            },

            skip() {
                if (!confirm('Yakin ingin melewati antrian ini?')) return;

                fetch('{{ route("operator.skip") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    },
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        this.showMessage('Antrian di-skip!');
                        setTimeout(() => location.reload(), 1000);
                    }
                });
            }
        }
    }
</script>
@endsection
