<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Profil</h2></x-slot>
    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <x-flash />
        <div class="bg-white shadow rounded p-6">
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf @method('PATCH')
                <div>
                    <x-input-label for="name" value="Nama" />
                    <x-text-input id="name" name="name" class="block w-full" :value="old('name', $user->name)" required />
                </div>
                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input id="email" name="email" type="email" class="block w-full" :value="old('email', $user->email)" required />
                </div>
                <div>
                    <x-input-label for="phone" value="No. HP" />
                    <x-text-input id="phone" name="phone" class="block w-full" :value="old('phone', $user->phone)" />
                </div>
                <x-primary-button>Simpan Profil</x-primary-button>
            </form>
        </div>
        <div class="bg-white shadow rounded p-6">
            @include('profile.partials.update-password-form')
        </div>
        <div class="bg-white shadow rounded p-6">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
