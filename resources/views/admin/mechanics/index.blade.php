<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Master Mekanik</h2></x-slot>
    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8">
        <x-flash />
        <div class="flex justify-between mb-4">
            <form method="GET" class="flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari mekanik..." class="border-gray-300 rounded-md text-sm">
                <button class="px-3 py-2 bg-gray-800 text-white rounded text-sm">Cari</button>
            </form>
            <a href="{{ route('admin.mechanics.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded text-sm">+ Tambah</a>
        </div>
        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left"><tr>
                    <th class="p-3">Foto</th><th class="p-3">Nama</th><th class="p-3">Spesialisasi</th><th class="p-3">Kuota/hari</th><th class="p-3">Total Ditangani</th><th class="p-3">Status</th><th class="p-3">Aksi</th>
                </tr></thead>
                <tbody>
                @forelse ($mechanics as $m)
                    <tr class="border-t">
                        <td class="p-3">@if($m->photo)<img src="{{ asset('storage/'.$m->photo) }}" class="h-12 w-12 object-cover rounded-full" alt="">@else - @endif</td>
                        <td class="p-3">{{ $m->name }}</td>
                        <td class="p-3">{{ $m->specialty ?? '-' }}</td>
                        <td class="p-3">{{ $m->daily_quota }}</td>
                        <td class="p-3">{{ $m->total_handled }}</td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded text-xs {{ $m->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' }}">{{ $m->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </td>
                        <td class="p-3 flex gap-2">
                            <a href="{{ route('admin.mechanics.edit', $m) }}" class="text-indigo-600">Edit</a>
                            <form method="POST" action="{{ route('admin.mechanics.destroy', $m) }}" onsubmit="return confirm('Hapus mekanik ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-4 text-center text-gray-500">Belum ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $mechanics->links() }}</div>
    </div>
</x-app-layout>
