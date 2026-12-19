@csrf
<div class="form-grid">
    <div class="field">
        <label class="label" for="guest_name">Nom du client</label>
        <input class="input" type="text" id="guest_name" name="guest_name" value="{{ old('guest_name', $reservation->guest_name ?? '') }}" placeholder="Ex. Marie Dupont" required>
        @error('guest_name') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label class="label" for="guest_phone">Téléphone <span class="optional">(optionnel)</span></label>
        <input class="input" type="text" id="guest_phone" name="guest_phone" value="{{ old('guest_phone', $reservation->guest_phone ?? '') }}" placeholder="Ex. 06 12 34 56 78">
        @error('guest_phone') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label class="label" for="room_id">Chambre</label>
        <select class="select" id="room_id" name="room_id" required>
            <option value="">Sélectionner une chambre</option>
            @foreach ($rooms as $room)
                <option value="{{ $room->id }}" @selected((string) old('room_id', $reservation->room_id ?? '') === (string) $room->id)>
                    Chambre {{ $room->number }} — {{ $room->name }} ({{ $room->type_label }})
                </option>
            @endforeach
        </select>
        @error('room_id') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label class="label" for="status">Statut</label>
        <select class="select" id="status" name="status" required>
            <option value="pending" @selected(old('status', $reservation->status ?? 'confirmed') === 'pending')>En attente</option>
            <option value="confirmed" @selected(old('status', $reservation->status ?? 'confirmed') === 'confirmed')>Confirmée</option>
            <option value="cancelled" @selected(old('status', $reservation->status ?? '') === 'cancelled')>Annulée</option>
        </select>
        @error('status') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label class="label" for="check_in">Date d'arrivée</label>
        <input class="input" type="date" id="check_in" name="check_in" value="{{ old('check_in', isset($reservation) ? $reservation->check_in->format('Y-m-d') : '') }}" required>
        @error('check_in') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label class="label" for="check_out">Date de départ</label>
        <input class="input" type="date" id="check_out" name="check_out" value="{{ old('check_out', isset($reservation) ? $reservation->check_out->format('Y-m-d') : '') }}" required>
        @error('check_out') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field full">
        <label class="label" for="notes">Notes <span class="optional">(optionnel)</span></label>
        <textarea class="textarea" id="notes" name="notes" placeholder="Demande particulière, heure d'arrivée prévue...">{{ old('notes', $reservation->notes ?? '') }}</textarea>
        @error('notes') <div class="field-error">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('reservations.index') }}" class="btn btn-ghost">Annuler</a>
</div>
