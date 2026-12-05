<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Booking</h2></x-slot>
    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <x-flash />
        <form method="POST" action="{{ route('user.bookings.update', $booking) }}" enctype="multipart/form-data" class="bg-white shadow rounded p-6">
            @csrf @method('PUT')
            @include('user.bookings._form')
            <div class="mt-6 flex gap-2">
                <x-primary-button>Perbarui</x-primary-button>
                <a href="{{ route('user.bookings.show', $booking) }}" class="px-4 py-2 border rounded text-sm">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
