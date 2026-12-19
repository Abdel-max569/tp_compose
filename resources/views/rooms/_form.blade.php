@csrf
<div class="form-grid">
    <div class="field">
        <label class="label" for="number">Numéro de chambre</label>
        <input class="input" type="text" id="number" name="number" value="{{ old('number', $room->number ?? '') }}" placeholder="Ex. 101" required>
        @error('number') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label class="label" for="name">Nom</label>
        <input class="input" type="text" id="name" name="name" value="{{ old('name', $room->name ?? '') }}" placeholder="Ex. Chambre Jardin" required>
        @error('name') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label class="label" for="type">Type</label>
        <select class="select" id="type" name="type" required>
            <option value="">Sélectionner un type</option>
            <option value="simple" @selected(old('type', $room->type ?? '') === 'simple')>Simple</option>
            <option value="double" @selected(old('type', $room->type ?? '') === 'double')>Double</option>
            <option value="suite" @selected(old('type', $room->type ?? '') === 'suite')>Suite</option>
        </select>
        @error('type') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label class="label" for="capacity">Capacité (personnes)</label>
        <input class="input" type="number" id="capacity" name="capacity" min="1" max="20" value="{{ old('capacity', $room->capacity ?? 1) }}" required>
        @error('capacity') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label class="label" for="price_per_night">Prix par nuit (€)</label>
        <input class="input" type="number" id="price_per_night" name="price_per_night" min="0" step="0.01" value="{{ old('price_per_night', $room->price_per_night ?? '') }}" placeholder="Ex. 85" required>
        @error('price_per_night') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label class="label" for="status">Statut</label>
        <select class="select" id="status" name="status" required>
            <option value="available" @selected(old('status', $room->status ?? 'available') === 'available')>Disponible</option>
            <option value="occupied" @selected(old('status', $room->status ?? '') === 'occupied')>Occupée</option>
            <option value="maintenance" @selected(old('status', $room->status ?? '') === 'maintenance')>Maintenance</option>
        </select>
        @error('status') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field full">
        <label class="label" for="description">Description <span class="optional">(optionnel)</span></label>
        <textarea class="textarea" id="description" name="description" placeholder="Quelques détails sur la chambre...">{{ old('description', $room->description ?? '') }}</textarea>
        @error('description') <div class="field-error">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('rooms.index') }}" class="btn btn-ghost">Annuler</a>
</div>
