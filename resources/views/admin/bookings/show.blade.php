<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Kelola Booking #{{ $booking->id }}</h2></x-slot>
    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <x-flash />
        <div class="bg-white shadow rounded p-6 space-y-2 text-sm">
            <p><b>Status:</b> <x-status-badge :status="$booking->status" /></p>
            <p><b>Pelanggan:</b> {{ $booking->user->name }} ({{ $booking->user->email }}, {{ $booking->user->phone ?? '-' }})</p>
            <p><b>Layanan:</b> {{ $booking->serviceType->name }} — Rp {{ number_format($booking->serviceType->price, 0, ',', '.') }}</p>
            <p><b>Mekanik:</b> {{ $booking->mechanic->name }}</p>
            <p><b>Jadwal:</b> {{ $booking->booking_date->format('d M Y') }}, {{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</p>
            <p><b>Kendaraan:</b> {{ $booking->vehicle_name }} ({{ $booking->plate_number }})</p>
            <p><b>Keluhan:</b> {{ $booking->complaint }}</p>
            @if ($booking->complaint_photo)
                <img src="{{ asset('storage/'.$booking->complaint_photo) }}" class="h-40 rounded" alt="Foto keluhan">
            @endif
            <hr>
            <p><b>Biaya Tambahan:</b> Rp {{ number_format($booking->additional_cost, 0, ',', '.') }} {{ $booking->additional_note ? '('.$booking->additional_note.')' : '' }}</p>
            <p class="text-lg"><b>Total:</b> Rp {{ number_format($booking->total_cost, 0, ',', '.') }}</p>
        </div>

        @if (count($nextStatuses))
            <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="bg-white shadow rounded p-6 space-y-4">
                @csrf @method('PATCH')
                <h3 class="font-semibold">Update Progres</h3>
                <div>
                    <x-input-label for="status" value="Status" />
                    <select id="status" name="status" class="block w-full border-gray-300 rounded-md">
                        <option value="{{ $booking->status }}">{{ ucfirst($booking->status) }} (tetap)</option>
                        @foreach ($nextStatuses as $st)
                            <option value="{{ $st }}">{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="additional_cost" value="Biaya Tambahan (Rp)" />
                        <x-text-input id="additional_cost" name="additional_cost" type="number" min="0" step="1000" class="block w-full" :value="old('additional_cost', (int) $booking->additional_cost)" />
                    </div>
                    <div>
                        <x-input-label for="additional_note" value="Keterangan Biaya" />
                        <x-text-input id="additional_note" name="additional_note" class="block w-full" :value="old('additional_note', $booking->additional_note)" />
                    </div>
                </div>
                <p class="text-xs text-gray-500">Total otomatis = harga layanan + biaya tambahan.</p>
                <x-primary-button>Simpan</x-primary-button>
            </form>
        @else
            <p class="text-sm text-gray-500">Booking sudah berstatus final, tidak bisa diubah lagi.</p>
        @endif

        <a href="{{ route('admin.bookings.index') }}" class="inline-block px-4 py-2 border rounded text-sm">Kembali</a>
    </div>
</x-app-layout>
