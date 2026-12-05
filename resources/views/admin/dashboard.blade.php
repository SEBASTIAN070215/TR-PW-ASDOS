<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Dashboard Admin</h2></x-slot>
    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8">
        @php
            $cards = [
                ['Total Pelanggan', $stats['total_users']],
                ['Total Booking', $stats['total_bookings']],
                ['Pending', $stats['pending']],
                ['Antre / Dikerjakan', $stats['in_progress']],
                ['Selesai', $stats['done']],
                ['Mekanik Aktif', $stats['mechanics_active']],
                ['Jenis Layanan', $stats['services']],
                ['Pendapatan (Selesai)', 'Rp '.number_format($stats['revenue'], 0, ',', '.')],
            ];
        @endphp
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach ($cards as [$label, $value])
                <div class="bg-white shadow rounded p-4">
                    <p class="text-xs text-gray-500">{{ $label }}</p>
                    <p class="text-2xl font-bold mt-1">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        <h3 class="mt-8 mb-2 font-semibold">Booking Terbaru</h3>
        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left"><tr><th class="p-3">Pelanggan</th><th class="p-3">Layanan</th><th class="p-3">Tanggal</th><th class="p-3">Status</th></tr></thead>
                <tbody>
                @forelse ($latest as $b)
                    <tr class="border-t">
                        <td class="p-3">{{ $b->user->name }}</td>
                        <td class="p-3">{{ $b->serviceType->name }}</td>
                        <td class="p-3">{{ $b->booking_date->format('d M Y') }}</td>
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
