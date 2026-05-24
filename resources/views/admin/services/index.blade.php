@extends('layouts.app')

@section('title', 'Kelola Layanan')

@section('page_title', '🏢 Kelola Layanan')

@section('content')
<div class="grid grid-cols-3 gap-6">
    <!-- Add Service Form -->
    <div class="col-span-1">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Tambah Layanan Baru</h3>
            <form method="POST" action="{{ route('admin.services.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Layanan</label>
                    <input id="name" name="name" type="text" required class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('name') }}">
                    @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center">
                    <input id="is_active" name="is_active" type="checkbox" class="h-4 w-4 text-indigo-600" checked>
                    <label for="is_active" class="ml-2 block text-sm text-gray-900">Aktif</label>
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    ➕ Tambah
                </button>
            </form>
        </div>
    </div>

    <!-- Services List -->
    <div class="col-span-2">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-700">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-700">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($services as $service)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-900 font-medium">{{ $service->name }}</td>
                            <td class="px-6 py-4 text-sm">
                                @if($service->is_active)
                                    <span class="px-3 py-1 text-xs font-bold bg-green-100 text-green-800 rounded-full">✓ Aktif</span>
                                @else
                                    <span class="px-3 py-1 text-xs font-bold bg-red-100 text-red-800 rounded-full">✗ Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm space-x-2">
                                <button type="button" onclick="editService({{ $service->id }}, '{{ $service->name }}', {{ $service->is_active ? 1 : 0 }})" class="text-indigo-600 hover:text-indigo-900 font-medium">✏️ Edit</button>
                                <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="inline-block" onsubmit="return confirm('Yakin hapus layanan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-medium">🗑️ Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-4 text-center text-gray-600">Belum ada layanan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $services->links() }}
        </div>
    </div>
</div>

<!-- Edit Modal (Simple inline) -->
<div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" onclick="closeEditModal()">
    <div class="bg-white rounded-lg shadow p-8 max-w-md w-full" onclick="event.stopPropagation()">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Edit Layanan</h3>
        <form id="editForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="edit_name" class="block text-sm font-medium text-gray-700">Nama Layanan</label>
                <input id="edit_name" name="name" type="text" required class="mt-1 block w-full border border-gray-300 rounded-lg px-3 py-2">
            </div>

            <div class="flex items-center">
                <input id="edit_is_active" name="is_active" type="checkbox" class="h-4 w-4 text-indigo-600">
                <label for="edit_is_active" class="ml-2 block text-sm text-gray-900">Aktif</label>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    ✓ Simpan
                </button>
                <button type="button" onclick="closeEditModal()" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-900 font-bold py-2 px-4 rounded">
                    ✗ Batal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function editService(id, name, isActive) {
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_is_active').checked = isActive === 1;
        document.getElementById('editForm').action = '/admin/services/' + id;
        document.getElementById('editModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>
@endsection
