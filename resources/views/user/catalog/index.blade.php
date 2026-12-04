<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Katalog Layanan & Perawatan Bengkel
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white p-4 rounded-lg shadow-sm">
                <form method="GET" action="{{ route('user.catalog.index') }}" class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari jenis servis (misal: Ganti Oli, Tune Up)..."
                        class="w-full md:w-1/2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">Cari</button>
                    @if(request('search'))
                        <a href="{{ route('user.catalog.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm">Reset</a>
                    @endif
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse ($serviceTypes as $service)
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden flex flex-col justify-between">
                        <div>
                            @if ($service->image)
                                <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="w-full h-44 object-cover">
                            @else
                                <div class="w-full h-44 bg-gray-100 flex items-center justify-center text-gray-400 text-sm">
                                    Layanan Bengkel
                                </div>
                            @endif
                            <div class="p-5">
                                <h3 class="text-lg font-bold text-gray-900">{{ $service->name }}</h3>
                                <p class="text-sm text-gray-600 mt-2">{{ $service->description ?? 'Perawatan standar sesuai prosedur bengkel.' }}</p>
                            </div>
                        </div>

                        <div class="px-5 py-4 bg-gray-50 border-t flex items-center justify-between">
                            <div>
                                <div class="text-xs text-gray-500">Mulai dari</div>
                                <div class="text-base font-bold text-blue-600">Rp {{ number_format($service->base_price, 0, ',', '.') }}</div>
                                <div class="text-xs text-gray-500">Estimasi: ±{{ $service->estimated_duration }} menit</div>
                            </div>
                            <a href="{{ route('user.bookings.create', ['service_type_id' => $service->id]) }}"
                               class="bg-gray-900 hover:bg-gray-800 text-white text-xs font-semibold px-3 py-2 rounded">
                                Booking
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 bg-white p-8 rounded-lg text-center text-gray-500">
                        Layanan yang dicari tidak ditemukan.
                    </div>
                @endforelse
            </div>

            <div>
                {{ $serviceTypes->links() }}
            </div>
        </div>
    </div>
</x-app-layout>