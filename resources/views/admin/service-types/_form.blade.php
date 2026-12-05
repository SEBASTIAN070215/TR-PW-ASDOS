@php $s = $serviceType ?? null; @endphp
<div class="space-y-4">
    <div>
        <x-input-label for="name" value="Nama Layanan" />
        <x-text-input id="name" name="name" class="block w-full" :value="old('name', $s?->name)" required />
    </div>
    <div>
        <x-input-label for="description" value="Deskripsi" />
        <textarea id="description" name="description" rows="3" class="block w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $s?->description) }}</textarea>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <x-input-label for="price" value="Harga (Rp)" />
            <x-text-input id="price" name="price" type="number" min="0" step="1000" class="block w-full" :value="old('price', $s?->price)" required />
        </div>
        <div>
            <x-input-label for="duration_minutes" value="Durasi (menit)" />
            <x-text-input id="duration_minutes" name="duration_minutes" type="number" min="15" step="15" class="block w-full" :value="old('duration_minutes', $s?->duration_minutes ?? 60)" required />
        </div>
    </div>
    <div>
        <x-input-label for="image" value="Gambar (jpg/png/webp, maks 2 MB)" />
        @if ($s?->image)
            <img src="{{ asset('storage/'.$s->image) }}" class="h-24 rounded mb-2" alt="">
        @endif
        <input id="image" name="image" type="file" accept="image/*" class="block w-full text-sm">
    </div>
</div>
