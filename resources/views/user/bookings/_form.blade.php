@php $b = $booking ?? null; @endphp
<div class="space-y-4">
    <div>
        <x-input-label for="service_type_id" value="Jenis Layanan" />
        <select id="service_type_id" name="service_type_id" class="block w-full border-gray-300 rounded-md" required>
            <option value="">-- pilih --</option>
            @foreach ($serviceTypes as $s)
                <option value="{{ $s->id }}" @selected(old('service_type_id', $b?->service_type_id ?? ($selectedService ?? null)) == $s->id)>
                    {{ $s->name }} — Rp {{ number_format($s->price, 0, ',', '.') }} ({{ $s->duration_minutes }} mnt)
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <x-input-label for="mechanic_id" value="Mekanik" />
        <select id="mechanic_id" name="mechanic_id" class="block w-full border-gray-300 rounded-md" required>
            <option value="">-- pilih --</option>
            @foreach ($mechanics as $m)
                <option value="{{ $m->id }}" @selected(old('mechanic_id', $b?->mechanic_id) == $m->id)>{{ $m->name }} ({{ $m->specialty ?? 'Umum' }})</option>
            @endforeach
        </select>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <x-input-label for="booking_date" value="Tanggal" />
            <x-text-input id="booking_date" name="booking_date" type="date" class="block w-full" min="{{ now()->toDateString() }}" :value="old('booking_date', $b?->booking_date?->toDateString())" required />
        </div>
        <div>
            <x-input-label for="start_time" value="Jam Mulai" />
            <x-text-input id="start_time" name="start_time" type="time" class="block w-full" :value="old('start_time', $b ? substr($b->start_time, 0, 5) : null)" required />
        </div>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <x-input-label for="vehicle_name" value="Kendaraan (merek/tipe)" />
            <x-text-input id="vehicle_name" name="vehicle_name" class="block w-full" :value="old('vehicle_name', $b?->vehicle_name)" required />
        </div>
        <div>
            <x-input-label for="plate_number" value="Plat Nomor" />
            <x-text-input id="plate_number" name="plate_number" class="block w-full" :value="old('plate_number', $b?->plate_number)" required />
        </div>
    </div>
    <div>
        <x-input-label for="complaint" value="Keluhan" />
        <textarea id="complaint" name="complaint" rows="3" class="block w-full border-gray-300 rounded-md" required>{{ old('complaint', $b?->complaint) }}</textarea>
    </div>
    <div>
        <x-input-label for="complaint_photo" value="Foto Keluhan (opsional, maks 2 MB)" />
        @if ($b?->complaint_photo)
            <img src="{{ asset('storage/'.$b->complaint_photo) }}" class="h-24 rounded mb-2" alt="">
            <p class="text-xs text-gray-500 mb-1">Upload foto baru akan menggantikan foto lama.</p>
        @endif
        <input id="complaint_photo" name="complaint_photo" type="file" accept="image/*" class="block w-full text-sm">
    </div>
    <p class="text-xs text-gray-500">Total biaya awal = harga layanan (dihitung otomatis). Biaya tambahan ditentukan admin.</p>
</div>
