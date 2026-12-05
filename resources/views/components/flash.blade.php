@if (session('success'))
    <div class="mb-4 rounded bg-green-100 border border-green-300 text-green-800 px-4 py-2">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="mb-4 rounded bg-red-100 border border-red-300 text-red-800 px-4 py-2">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="mb-4 rounded bg-red-100 border border-red-300 text-red-800 px-4 py-2">
        <ul class="list-disc ml-5 text-sm">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif
