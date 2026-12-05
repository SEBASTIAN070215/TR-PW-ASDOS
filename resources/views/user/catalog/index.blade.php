<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Katalog Layanan</h2></x-slot>
    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8">
        <x-flash />
        <form method="GET" class="flex gap-2 mb-6">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari layanan..." class="border-gray-300 rounded-md text-sm w-64">
            <button class="px-3 py-2 bg-gray-800 text-white rounded text-sm">Cari</button>
        </form>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($serviceTypes as $s)
                <div class="bg-white shadow rounded overflow-hidden flex flex-col">
                    @if ($s->image)
                        <img src="{{ asset('storage/'.$s->image) }}" class="h-40 w-full object-cover" alt="{{ $s->name }}">
                    @else
                        <div class="h-40 bg-gray-200 flex items-center justify-center text-gray-400">Tanpa gambar</div>
                    @endif
                    <div class="p-4 flex-1 flex flex-col">
                        <h3 class="font-semibold text-lg">{{ $s->name }}</h3>
                        <p class="text-sm text-gray-600 flex-1">{{ \Illuminate\Support\Str::limit($s->description, 90) }}</p>
                        <p class="mt-2 font-bold text-indigo-700">Rp {{ number_format($s->price, 0, ',', '.') }}</p>
                        <p class="text-xs text-gray-500">Estimasi {{ $s->duration_minutes }} menit</p>
                        <a href="{{ route('user.bookings.create', ['service_type_id' => $s->id]) }}" class="mt-3 text-center px-3 py-2 bg-indigo-600 text-white rounded text-sm">Booking</a>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 col-span-3">Layanan tidak ditemukan.</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $serviceTypes->links() }}</div>
    </div>
</x-app-layout>
