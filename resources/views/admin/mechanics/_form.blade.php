@php $m = $mechanic ?? null; @endphp
<div class="space-y-4">
    <div>
        <x-input-label for="name" value="Nama Mekanik" />
        <x-text-input id="name" name="name" class="block w-full" :value="old('name', $m?->name)" required />
    </div>
    <div>
        <x-input-label for="specialty" value="Spesialisasi" />
        <x-text-input id="specialty" name="specialty" class="block w-full" :value="old('specialty', $m?->specialty)" />
    </div>
    <div>
        <x-input-label for="daily_quota" value="Kuota Harian (jumlah booking/hari)" />
        <x-text-input id="daily_quota" name="daily_quota" type="number" min="1" max="50" class="block w-full" :value="old('daily_quota', $m?->daily_quota ?? 5)" required />
    </div>
    <div>
        <x-input-label for="photo" value="Foto (jpg/png/webp, maks 2 MB)" />
        @if ($m?->photo)
            <img src="{{ asset('storage/'.$m->photo) }}" class="h-24 rounded mb-2" alt="">
        @endif
        <input id="photo" name="photo" type="file" accept="image/*" class="block w-full text-sm">
    </div>
    <label class="flex items-center gap-2">
        <input type="checkbox" name="is_active" value="1" class="rounded" @checked(old('is_active', $m?->is_active ?? true))>
        <span class="text-sm">Aktif (bisa dipilih saat booking)</span>
    </label>
</div>
