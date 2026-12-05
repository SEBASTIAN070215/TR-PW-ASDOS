@props(['status'])
@php
    $colors = [
        'pending' => 'bg-yellow-100 text-yellow-800',
        'antre' => 'bg-blue-100 text-blue-800',
        'dikerjakan' => 'bg-purple-100 text-purple-800',
        'selesai' => 'bg-green-100 text-green-800',
        'dibatalkan' => 'bg-red-100 text-red-800',
    ];
@endphp
<span class="px-2 py-1 rounded text-xs font-semibold {{ $colors[$status] ?? 'bg-gray-100' }}">{{ ucfirst($status) }}</span>
