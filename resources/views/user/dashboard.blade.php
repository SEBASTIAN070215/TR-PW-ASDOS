<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Dashboard</h2></x-slot>
    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8">
        @php
            $cards = [
                ['Total Booking', $stats['total']],
                ['Pending', $stats['pending']],
                ['Sedang Diproses', $stats['active']],
                ['Selesai', $stats['done']],
                ['Total Biaya (Selesai)', 'Rp '.number_format($stats['spent'], 0, ',', '.')],
            ];
        @endphp
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            @foreach ($cards as [$label, $value])
                <div class="bg-white shadow rounded p-4">
                    <p class="text-xs text-gray-500">{{ $label }}</p>
                    <p class="text-xl font-bold mt-1">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        <div class="flex justify-between items-center mt-8 mb-2">
            <h3 class="font-semibold">Booking Terbaru</h3>
            <a href="{{ route('user.bookings.create') }}" class="px-3 py-2 bg-indigo-600 text-white rounded text-sm">+ Booking Baru</a>
        </div>
        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left"><tr><th class="p-3">Layanan</th><th class="p-3">Mekanik</th><th class="p-3">Tanggal</th><th class="p-3">Status</th></tr></thead>
                <tbody>
                @forelse ($latest as $b)
                    <tr class="border-t">
                        <td class="p-3"><a class="text-indigo-600" href="{{ route('user.bookings.show', $b) }}">{{ $b->serviceType->name }}</a></td>
                        <td class="p-3">{{ $b->mechanic->name }}</td>
                        <td class="p-3">{{ $b->booking_date->format('d M Y') }} {{ substr($b->start_time, 0, 5) }}</td>
                        <td class="p-3"><x-status-badge :status="$b->status" /></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-4 text-center text-gray-500">Belum ada booking.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
