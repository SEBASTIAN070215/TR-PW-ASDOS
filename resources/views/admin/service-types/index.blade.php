<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Master Layanan</h2></x-slot>
    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8">
        <x-flash />
        <div class="flex justify-between mb-4">
            <form method="GET" class="flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari layanan..." class="border-gray-300 rounded-md text-sm">
                <button class="px-3 py-2 bg-gray-800 text-white rounded text-sm">Cari</button>
            </form>
            <a href="{{ route('admin.service-types.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded text-sm">+ Tambah</a>
        </div>
        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left"><tr>
                    <th class="p-3">Gambar</th><th class="p-3">Nama</th><th class="p-3">Harga</th><th class="p-3">Durasi</th><th class="p-3">Aksi</th>
                </tr></thead>
                <tbody>
                @forelse ($serviceTypes as $s)
                    <tr class="border-t">
                        <td class="p-3">@if($s->image)<img src="{{ asset('storage/'.$s->image) }}" class="h-12 rounded" alt="">@else - @endif</td>
                        <td class="p-3">{{ $s->name }}</td>
                        <td class="p-3">Rp {{ number_format($s->price, 0, ',', '.') }}</td>
                        <td class="p-3">{{ $s->duration_minutes }} mnt</td>
                        <td class="p-3 flex gap-2">
                            <a href="{{ route('admin.service-types.edit', $s) }}" class="text-indigo-600">Edit</a>
                            <form method="POST" action="{{ route('admin.service-types.destroy', $s) }}" onsubmit="return confirm('Hapus layanan ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-4 text-center text-gray-500">Belum ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $serviceTypes->links() }}</div>
    </div>
</x-app-layout>
