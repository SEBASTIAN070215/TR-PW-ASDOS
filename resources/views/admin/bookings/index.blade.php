<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Booking Masuk</h2></x-slot>
    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <x-flash />
        <form method="GET" class="flex flex-wrap gap-2 mb-4">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari pelanggan/plat/kendaraan..." class="border-gray-300 rounded-md text-sm">
            <select name="status" class="border-gray-300 rounded-md text-sm">
                <option value="">Semua status</option>
                @foreach (\App\Models\Booking::STATUSES as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <select name="mechanic_id" class="border-gray-300 rounded-md text-sm">
                <option value="">Semua mekanik</option>
                @foreach ($mechanics as $m)
                    <option value="{{ $m->id }}" @selected(request('mechanic_id') == $m->id)>{{ $m->name }}</option>
                @endforeach
            </select>
            <button class="px-3 py-2 bg-gray-800 text-white rounded text-sm">Filter</button>
            <a href="{{ route('admin.bookings.index') }}" class="px-3 py-2 border rounded text-sm">Reset</a>
        </form>
        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left"><tr>
                    <th class="p-3">#</th><th class="p-3">Pelanggan</th><th class="p-3">Layanan</th><th class="p-3">Mekanik</th><th class="p-3">Jadwal</th><th class="p-3">Total</th><th class="p-3">Status</th><th class="p-3">Aksi</th>
                </tr></thead>
                <tbody>
                @forelse ($bookings as $b)
                    <tr class="border-t">
                        <td class="p-3">{{ $b->id }}</td>
                        <td class="p-3">{{ $b->user->name }}</td>
                        <td class="p-3">{{ $b->serviceType->name }}</td>
                        <td class="p-3">{{ $b->mechanic->name }}</td>
                        <td class="p-3">{{ $b->booking_date->format('d M Y') }}, {{ substr($b->start_time, 0, 5) }}</td>
                        <td class="p-3">Rp {{ number_format($b->total_cost, 0, ',', '.') }}</td>
                        <td class="p-3"><x-status-badge :status="$b->status" /></td>
                        <td class="p-3"><a href="{{ route('admin.bookings.show', $b) }}" class="text-indigo-600">Kelola</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="p-4 text-center text-gray-500">Tidak ada booking.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $bookings->links() }}</div>
    </div>
</x-app-layout>
