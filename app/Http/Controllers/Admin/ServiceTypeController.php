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
        $query = ServiceType::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $serviceTypes = $query->latest()->paginate(10)->withQueryString();

        return view('admin.service-types.index', compact('serviceTypes'));
    }

    public function create()
    {
        return view('admin.service-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_price' => 'required|integer|min:0',
            'estimated_duration' => 'required|integer|min:10',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('service-types', 'public');
        }

        ServiceType::create($validated);

        return redirect()->route('admin.service-types.index')
            ->with('success', 'Jenis servis berhasil ditambahkan.');
    }

    public function show(ServiceType $serviceType)
    {
        return redirect()->route('admin.service-types.edit', $serviceType);
    }

    public function edit(ServiceType $serviceType)
    {
        return view('admin.service-types.edit', compact('serviceType'));
    }

    public function update(Request $request, ServiceType $serviceType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_price' => 'required|integer|min:0',
            'estimated_duration' => 'required|integer|min:10',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($serviceType->image && Storage::disk('public')->exists($serviceType->image)) {
                Storage::disk('public')->delete($serviceType->image);
            }
            $validated['image'] = $request->file('image')->store('service-types', 'public');
        }

        $serviceType->update($validated);

        return redirect()->route('admin.service-types.index')
            ->with('success', 'Jenis servis berhasil diperbarui.');
    }

    public function destroy(ServiceType $serviceType)
    {
        if ($serviceType->image && Storage::disk('public')->exists($serviceType->image)) {
            Storage::disk('public')->delete($serviceType->image);
        }

        $serviceType->delete();

        return redirect()->route('admin.service-types.index')
            ->with('success', 'Jenis servis berhasil dihapus.');
    }
}