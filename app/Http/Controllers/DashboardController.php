<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Mechanic;
use App\Models\ServiceType;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $stats = [
                'total_users' => User::where('role', 'user')->count(),
                'total_bookings' => Booking::count(),
                'pending' => Booking::where('status', 'pending')->count(),
                'in_progress' => Booking::whereIn('status', ['antre', 'dikerjakan'])->count(),
                'done' => Booking::where('status', 'selesai')->count(),
                'mechanics_active' => Mechanic::where('is_active', true)->count(),
                'services' => ServiceType::count(),
                'revenue' => Booking::where('status', 'selesai')->sum('total_cost'),
            ];
            $latest = Booking::with(['user', 'serviceType'])->latest()->take(5)->get();

            return view('admin.dashboard', compact('stats', 'latest'));
        }

        $mine = Booking::where('user_id', $user->id);
        $stats = [
            'total' => (clone $mine)->count(),
            'pending' => (clone $mine)->where('status', 'pending')->count(),
            'active' => (clone $mine)->whereIn('status', ['antre', 'dikerjakan'])->count(),
            'done' => (clone $mine)->where('status', 'selesai')->count(),
            'spent' => (clone $mine)->where('status', 'selesai')->sum('total_cost'),
        ];
        $latest = Booking::with(['serviceType', 'mechanic'])->where('user_id', $user->id)->latest()->take(5)->get();

        return view('user.dashboard', compact('stats', 'latest'));
    }
}
