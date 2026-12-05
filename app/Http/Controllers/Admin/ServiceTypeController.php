<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceTypeController extends Controller
{
    public function index(Request $request)
    {
        $serviceTypes = ServiceType::query()
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()->paginate(10)->withQueryString();

        return view('admin.service-types.index', compact('serviceTypes'));
    }

    public function create()
    {
        return view('admin.service-types.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('service-types', 'public');
        }

        ServiceType::create($data);

        return redirect()->route('admin.service-types.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(ServiceType $serviceType)
    {
        return view('admin.service-types.edit', compact('serviceType'));
    }

    public function update(Request $request, ServiceType $serviceType)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            if ($serviceType->image) {
                Storage::disk('public')->delete($serviceType->image);
            }
            $data['image'] = $request->file('image')->store('service-types', 'public');
        }

        $serviceType->update($data);

        return redirect()->route('admin.service-types.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(ServiceType $serviceType)
    {
        if ($serviceType->bookings()->exists()) {
            return back()->with('error', 'Layanan tidak dapat dihapus karena sudah dipakai pada booking.');
        }

        if ($serviceType->image) {
            Storage::disk('public')->delete($serviceType->image);
        }
        $serviceType->delete();

        return back()->with('success', 'Layanan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:720'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
