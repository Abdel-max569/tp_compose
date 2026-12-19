<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(): View
    {
        $rooms = Room::orderBy('number')->get();

        return view('rooms.index', compact('rooms'));
    }

    public function create(): View
    {
        return view('rooms.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'number' => ['required', 'string', 'max:20', 'unique:rooms,number'],
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:simple,double,suite'],
            'capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:available,occupied,maintenance'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'number.required' => 'Le numéro de chambre est requis.',
            'number.unique' => 'Ce numéro de chambre existe déjà.',
            'name.required' => 'Le nom est requis.',
            'type.required' => 'Le type est requis.',
            'capacity.required' => 'La capacité est requise.',
            'price_per_night.required' => 'Le prix par nuit est requis.',
        ]);

        Room::create($data);

        return redirect()->route('rooms.index')->with('success', 'Chambre ajoutée avec succès.');
    }

    public function edit(Room $room): View
    {
        return view('rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $data = $request->validate([
            'number' => ['required', 'string', 'max:20', 'unique:rooms,number,' . $room->id],
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:simple,double,suite'],
            'capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:available,occupied,maintenance'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $room->update($data);

        return redirect()->route('rooms.index')->with('success', 'Chambre mise à jour.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $room->delete();

        return redirect()->route('rooms.index')->with('success', 'Chambre supprimée.');
    }
}
