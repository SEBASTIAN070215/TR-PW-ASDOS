<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mechanic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MechanicController extends Controller
{
    public function index(Request $request)
    {
        $mechanics = Mechanic::query()
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()->paginate(10)->withQueryString();

        return view('admin.mechanics.index', compact('mechanics'));
    }

    public function create()
    {
        return view('admin.mechanics.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('mechanics', 'public');
        }

        Mechanic::create($data);

        return redirect()->route('admin.mechanics.index')->with('success', 'Mekanik berhasil ditambahkan.');
    }

    public function edit(Mechanic $mechanic)
    {
        return view('admin.mechanics.edit', compact('mechanic'));
    }

    public function update(Request $request, Mechanic $mechanic)
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('photo')) {
            if ($mechanic->photo) {
                Storage::disk('public')->delete($mechanic->photo);
            }
            $data['photo'] = $request->file('photo')->store('mechanics', 'public');
        }

        $mechanic->update($data);

        return redirect()->route('admin.mechanics.index')->with('success', 'Mekanik berhasil diperbarui.');
    }

    public function destroy(Mechanic $mechanic)
    {
        if ($mechanic->bookings()->exists()) {
            return back()->with('error', 'Mekanik punya riwayat booking. Nonaktifkan saja, jangan dihapus.');
        }

        if ($mechanic->photo) {
            Storage::disk('public')->delete($mechanic->photo);
        }
        $mechanic->delete();

        return back()->with('success', 'Mekanik berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'specialty' => ['nullable', 'string', 'max:255'],
            'daily_quota' => ['required', 'integer', 'min:1', 'max:50'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
