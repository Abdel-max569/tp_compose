<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(): View
    {
        $reservations = Reservation::with('room')
            ->orderByDesc('check_in')
            ->get();

        return view('reservations.index', compact('reservations'));
    }

    public function create(): View
    {
        $rooms = Room::orderBy('number')->get();

        return view('reservations.create', compact('rooms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'guest_name' => ['required', 'string', 'max:120'],
            'guest_phone' => ['nullable', 'string', 'max:40'],
            'check_in' => ['required', 'date'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'status' => ['required', 'in:pending,confirmed,cancelled'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'room_id.required' => 'Veuillez sélectionner une chambre.',
            'guest_name.required' => 'Le nom du client est requis.',
            'check_in.required' => 'La date d\'arrivée est requise.',
            'check_out.required' => 'La date de départ est requise.',
            'check_out.after' => 'La date de départ doit être après la date d\'arrivée.',
        ]);

        Reservation::create($data);

        if ($data['status'] === 'confirmed') {
            Room::where('id', $data['room_id'])->update(['status' => 'occupied']);
        }

        return redirect()->route('reservations.index')->with('success', 'Réservation enregistrée.');
    }

    public function edit(Reservation $reservation): View
    {
        $rooms = Room::orderBy('number')->get();

        return view('reservations.edit', compact('reservation', 'rooms'));
    }

    public function update(Request $request, Reservation $reservation): RedirectResponse
    {
        $data = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'guest_name' => ['required', 'string', 'max:120'],
            'guest_phone' => ['nullable', 'string', 'max:40'],
            'check_in' => ['required', 'date'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'status' => ['required', 'in:pending,confirmed,cancelled'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $reservation->update($data);

        if ($data['status'] === 'confirmed') {
            Room::where('id', $data['room_id'])->update(['status' => 'occupied']);
        } elseif ($data['status'] === 'cancelled') {
            $room = Room::find($data['room_id']);
            if ($room && $room->status === 'occupied') {
                $room->update(['status' => 'available']);
            }
        }

        return redirect()->route('reservations.index')->with('success', 'Réservation mise à jour.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reservation->delete();

        return redirect()->route('reservations.index')->with('success', 'Réservation supprimée.');
    }
}
