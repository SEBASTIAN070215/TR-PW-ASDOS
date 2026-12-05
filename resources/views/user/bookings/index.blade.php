<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Riwayat Booking</h2></x-slot>
    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8">
        <x-flash />
        <div class="flex flex-wrap justify-between gap-2 mb-4">
            <form method="GET" class="flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kendaraan/plat/layanan..." class="border-gray-300 rounded-md text-sm">
                <select name="status" class="border-gray-300 rounded-md text-sm">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Booking::STATUSES as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button class="px-3 py-2 bg-gray-800 text-white rounded text-sm">Filter</button>
            </form>
            <a href="{{ route('user.bookings.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded text-sm">+ Booking Baru</a>
        </div>
        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left"><tr>
                    <th class="p-3">Layanan</th><th class="p-3">Kendaraan</th><th class="p-3">Mekanik</th><th class="p-3">Jadwal</th><th class="p-3">Total</th><th class="p-3">Status</th><th class="p-3">Aksi</th>
                </tr></thead>
                <tbody>
                @forelse ($bookings as $b)
                    <tr class="border-t">
                        <td class="p-3">{{ $b->serviceType->name }}</td>
                        <td class="p-3">{{ $b->vehicle_name }} <span class="text-gray-500">({{ $b->plate_number }})</span></td>
                        <td class="p-3">{{ $b->mechanic->name }}</td>
                        <td class="p-3">{{ $b->booking_date->format('d M Y') }}, {{ substr($b->start_time, 0, 5) }}–{{ substr($b->end_time, 0, 5) }}</td>
                        <td class="p-3">Rp {{ number_format($b->total_cost, 0, ',', '.') }}</td>
                        <td class="p-3"><x-status-badge :status="$b->status" /></td>
                        <td class="p-3 flex gap-2">
                            <a href="{{ route('user.bookings.show', $b) }}" class="text-indigo-600">Detail</a>
                            @if ($b->status === 'pending')
                                <a href="{{ route('user.bookings.edit', $b) }}" class="text-yellow-600">Edit</a>
                                <form method="POST" action="{{ route('user.bookings.destroy', $b) }}" onsubmit="return confirm('Batalkan booking ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600">Batal</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-4 text-center text-gray-500">Belum ada booking.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $bookings->links() }}</div>
    </div>
</x-app-layout>
