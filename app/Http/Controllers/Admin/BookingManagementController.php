<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Mechanic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookingManagementController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::with(['user', 'serviceType', 'mechanic'])
            ->when($request->q, fn ($q, $s) => $q->where(function ($w) use ($s) {
                $w->where('vehicle_name', 'like', "%{$s}%")
                  ->orWhere('plate_number', 'like', "%{$s}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"));
            }))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->mechanic_id, fn ($q, $m) => $q->where('mechanic_id', $m))
            ->latest()->paginate(10)->withQueryString();

        $mechanics = Mechanic::orderBy('name')->get();

        return view('admin.bookings.index', compact('bookings', 'mechanics'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'serviceType', 'mechanic']);
        $nextStatuses = Booking::FLOW[$booking->status];

        return view('admin.bookings.show', compact('booking', 'nextStatuses'));
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Booking::STATUSES)],
            'additional_cost' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'additional_note' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($booking, $data) {
            // kunci baris agar tidak terjadi update ganda bersamaan
            $b = Booking::with('serviceType')->lockForUpdate()->findOrFail($booking->id);
            $old = $b->status;
            $new = $data['status'];

            if (in_array($old, ['selesai', 'dibatalkan'], true)) {
                throw ValidationException::withMessages(['status' => 'Booking yang sudah selesai/dibatalkan tidak dapat diubah.']);
            }
            if ($new !== $old && ! in_array($new, Booking::FLOW[$old], true)) {
                throw ValidationException::withMessages(['status' => "Transisi {$old} → {$new} tidak diizinkan."]);
            }

            $extra = (float) ($data['additional_cost'] ?? 0);

            $b->status = $new;
            $b->additional_cost = $extra;
            $b->additional_note = $data['additional_note'] ?? null;
            $b->total_cost = $b->serviceType->price + $extra; // hitung ulang otomatis
            $b->save();

            // Selesai => tambah total_handled mekanik (satu transaksi dengan update status)
            if ($old !== 'selesai' && $new === 'selesai') {
                Mechanic::whereKey($b->mechanic_id)->increment('total_handled');
            }
        });

        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Booking berhasil diperbarui.');
    }
}
