<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalRooms = Room::count();
        $availableRooms = Room::where('status', 'available')->count();
        $occupiedRooms = Room::where('status', 'occupied')->count();
        $maintenanceRooms = Room::where('status', 'maintenance')->count();

        $todayArrivals = Reservation::whereDate('check_in', today())
            ->where('status', '!=', 'cancelled')
            ->count();

        $todayDepartures = Reservation::whereDate('check_out', today())
            ->where('status', '!=', 'cancelled')
            ->count();

        $recentReservations = Reservation::with('room')
            ->latest()
            ->take(5)
            ->get();

        $rooms = Room::orderBy('number')->get();

        return view('dashboard', compact(
            'totalRooms',
            'availableRooms',
            'occupiedRooms',
            'maintenanceRooms',
            'todayArrivals',
            'todayDepartures',
            'recentReservations',
            'rooms'
        ));
    }
}
