<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Mekanik</h2></x-slot>
    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <x-flash />
        <form method="POST" action="{{ route('admin.mechanics.update', $mechanic) }}" enctype="multipart/form-data" class="bg-white shadow rounded p-6">
            @csrf @method('PUT')
            @include('admin.mechanics._form')
            <div class="mt-6 flex gap-2">
                <x-primary-button>Perbarui</x-primary-button>
                <a href="{{ route('admin.mechanics.index') }}" class="px-4 py-2 border rounded text-sm">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
