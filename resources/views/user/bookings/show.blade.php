<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Detail Booking #{{ $booking->id }}</h2></x-slot>
    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <x-flash />
        <div class="bg-white shadow rounded p-6 space-y-2 text-sm">
            <p><b>Status:</b> <x-status-badge :status="$booking->status" /></p>
            <p><b>Layanan:</b> {{ $booking->serviceType->name }}</p>
            <p><b>Mekanik:</b> {{ $booking->mechanic->name }}</p>
            <p><b>Jadwal:</b> {{ $booking->booking_date->format('d M Y') }}, {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</p>
            <p><b>Kendaraan:</b> {{ $booking->vehicle_name }} ({{ $booking->plate_number }})</p>
            <p><b>Keluhan:</b> {{ $booking->complaint }}</p>
            @if ($booking->complaint_photo)
                <img src="{{ asset('storage/'.$booking->complaint_photo) }}" class="h-40 rounded" alt="Foto keluhan">
            @endif
            <hr>
            <p><b>Harga Layanan:</b> Rp {{ number_format($booking->serviceType->price, 0, ',', '.') }}</p>
            <p><b>Biaya Tambahan:</b> Rp {{ number_format($booking->additional_cost, 0, ',', '.') }} {{ $booking->additional_note ? '('.$booking->additional_note.')' : '' }}</p>
            <p class="text-lg"><b>Total:</b> Rp {{ number_format($booking->total_cost, 0, ',', '.') }}</p>
        </div>
        <div class="mt-4 flex gap-2">
            <a href="{{ route('user.bookings.index') }}" class="px-4 py-2 border rounded text-sm">Kembali</a>
            @if ($booking->status === 'pending')
                <a href="{{ route('user.bookings.edit', $booking) }}" class="px-4 py-2 bg-yellow-500 text-white rounded text-sm">Edit</a>
                <form method="POST" action="{{ route('user.bookings.destroy', $booking) }}" onsubmit="return confirm('Batalkan booking ini?')">
                    @csrf @method('DELETE')
                    <button class="px-4 py-2 bg-red-600 text-white rounded text-sm">Batalkan</button>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
