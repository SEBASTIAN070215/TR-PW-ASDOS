<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Mechanic;
use App\Models\ServiceType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::with(['serviceType', 'mechanic'])
            ->where('user_id', auth()->id())
            ->when($request->q, fn ($q, $s) => $q->where(function ($w) use ($s) {
                $w->where('vehicle_name', 'like', "%{$s}%")
                  ->orWhere('plate_number', 'like', "%{$s}%")
                  ->orWhereHas('serviceType', fn ($x) => $x->where('name', 'like', "%{$s}%"));
            }))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()->paginate(10)->withQueryString();

        return view('user.bookings.index', compact('bookings'));
    }

    public function create(Request $request)
    {
        return view('user.bookings.create', [
            'serviceTypes' => ServiceType::orderBy('name')->get(),
            'mechanics' => Mechanic::where('is_active', true)->orderBy('name')->get(),
            'selectedService' => $request->query('service_type_id'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $service = ServiceType::findOrFail($data['service_type_id']);
        $end = $this->checkSchedule($data, $service);

        if ($request->hasFile('complaint_photo')) {
            $data['complaint_photo'] = $request->file('complaint_photo')->store('complaints', 'public');
        }

        Booking::create($data + [
            'user_id' => auth()->id(),
            'end_time' => $end,
            'status' => 'pending',
            'additional_cost' => 0,
            'total_cost' => $service->price, // dihitung di backend, bukan dari input user
        ]);

        return redirect()->route('user.bookings.index')->with('success', 'Booking berhasil dibuat. Menunggu konfirmasi admin.');
    }

    public function show(Booking $booking)
    {
        $this->authorizeOwner($booking);
        $booking->load(['serviceType', 'mechanic']);

        return view('user.bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        $this->authorizeOwner($booking);
        $this->ensurePending($booking);

        return view('user.bookings.edit', [
            'booking' => $booking,
            'serviceTypes' => ServiceType::orderBy('name')->get(),
            'mechanics' => Mechanic::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Booking $booking)
    {
        $this->authorizeOwner($booking);
        $this->ensurePending($booking);

        $data = $this->validated($request);
        $service = ServiceType::findOrFail($data['service_type_id']);
        $end = $this->checkSchedule($data, $service, $booking->id);

        if ($request->hasFile('complaint_photo')) {
            if ($booking->complaint_photo) {
                Storage::disk('public')->delete($booking->complaint_photo); // hapus foto lama
            }
            $data['complaint_photo'] = $request->file('complaint_photo')->store('complaints', 'public');
        }

        $booking->update($data + [
            'end_time' => $end,
            'total_cost' => $service->price,
        ]);

        return redirect()->route('user.bookings.show', $booking)->with('success', 'Booking berhasil diperbarui.');
    }

    /** Batalkan booking (hanya Pending) */
    public function destroy(Booking $booking)
    {
        $this->authorizeOwner($booking);
        $this->ensurePending($booking);

        if ($booking->complaint_photo) {
            Storage::disk('public')->delete($booking->complaint_photo);
        }
        $booking->update(['status' => 'dibatalkan', 'complaint_photo' => null]);

        return redirect()->route('user.bookings.index')->with('success', 'Booking dibatalkan.');
    }

    // ---------------------------------------------------------------

    /** Ownership check: booking milik orang lain => 403 */
    private function authorizeOwner(Booking $booking): void
    {
        abort_if($booking->user_id !== auth()->id(), 403, 'Ini bukan booking Anda.');
    }

    private function ensurePending(Booking $booking): void
    {
        abort_if($booking->status !== 'pending', 403, 'Hanya booking berstatus Pending yang bisa diubah/dibatalkan.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'service_type_id' => ['required', 'exists:service_types,id'],
            'mechanic_id' => ['required', Rule::exists('mechanics', 'id')->where('is_active', true)],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'vehicle_name' => ['required', 'string', 'max:255'],
            'plate_number' => ['required', 'string', 'max:20'],
            'complaint' => ['required', 'string', 'max:1000'],
            'complaint_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    /**
     * Validasi kuota harian mekanik + anti-bentrok jam.
     * Mengembalikan jam selesai (H:i:s).
     */
    private function checkSchedule(array $data, ServiceType $service, ?int $ignoreId = null): string
    {
        $start = Carbon::createFromFormat('H:i', $data['start_time']);
        $end = $start->copy()->addMinutes($service->duration_minutes);

        if ($end->toDateString() !== $start->toDateString()) {
            throw ValidationException::withMessages(['start_time' => 'Durasi layanan melewati tengah malam, pilih jam lebih awal.']);
        }

        // Jika hari ini, jam tidak boleh sudah lewat
        if ($data['booking_date'] === now()->toDateString() && $start->format('H:i') <= now()->format('H:i')) {
            throw ValidationException::withMessages(['start_time' => 'Jam sudah lewat.']);
        }

        $mechanic = Mechanic::findOrFail($data['mechanic_id']);

        $sameDay = Booking::where('mechanic_id', $mechanic->id)
            ->whereDate('booking_date', $data['booking_date'])
            ->whereIn('status', Booking::ACTIVE)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId));

        if ((clone $sameDay)->count() >= $mechanic->daily_quota) {
            throw ValidationException::withMessages([
                'mechanic_id' => "Kuota harian {$mechanic->name} sudah penuh pada tanggal tersebut.",
            ]);
        }

        $bentrok = (clone $sameDay)
            ->where('start_time', '<', $end->format('H:i:s'))
            ->where('end_time', '>', $start->format('H:i:s'))
            ->exists();

        if ($bentrok) {
            throw ValidationException::withMessages([
                'start_time' => 'Jam bentrok dengan booking lain milik mekanik ini. Pilih jam/mekanik lain.',
            ]);
        }

        return $end->format('H:i:s');
    }
}
