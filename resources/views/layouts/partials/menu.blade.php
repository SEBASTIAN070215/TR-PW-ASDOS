<x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-nav-link>
@if (auth()->user()->isAdmin())
    <x-nav-link :href="route('admin.service-types.index')" :active="request()->routeIs('admin.service-types.*')">Layanan</x-nav-link>
    <x-nav-link :href="route('admin.mechanics.index')" :active="request()->routeIs('admin.mechanics.*')">Mekanik</x-nav-link>
    <x-nav-link :href="route('admin.bookings.index')" :active="request()->routeIs('admin.bookings.*')">Booking Masuk</x-nav-link>
@else
    <x-nav-link :href="route('user.catalog.index')" :active="request()->routeIs('user.catalog.*')">Katalog</x-nav-link>
    <x-nav-link :href="route('user.bookings.index')" :active="request()->routeIs('user.bookings.*')">Booking Saya</x-nav-link>
@endif
