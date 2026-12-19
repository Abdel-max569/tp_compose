@extends('layouts.app')

@section('title', 'Chambres')

@section('content')
    <div class="page-header">
        <div>
            <p class="page-kicker">Hébergement</p>
            <h1 class="page-title">Chambres</h1>
            <p class="page-subtitle">Gérez les chambres et leur disponibilité.</p>
        </div>
        <a href="{{ route('rooms.create') }}" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Ajouter une chambre
        </a>
    </div>

    <div class="panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Liste des chambres</h2>
                <p class="panel-subtitle">{{ $rooms->count() }} chambre(s) au total</p>
            </div>
        </div>

        @if ($rooms->isEmpty())
            <div class="empty-state">
                <p class="empty-state-title">Aucune chambre enregistrée</p>
                <p>Commencez par ajouter une chambre pour suivre votre hébergement.</p>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Numéro</th>
                            <th>Nom</th>
                            <th>Type</th>
                            <th>Capacité</th>
                            <th>Prix / nuit</th>
                            <th>Statut</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rooms as $room)
                            <tr>
                                <td class="td-strong">{{ $room->number }}</td>
                                <td>{{ $room->name }}</td>
                                <td class="td-muted">{{ $room->type_label }}</td>
                                <td class="td-muted">{{ $room->capacity }} pers.</td>
                                <td class="td-muted">{{ number_format($room->price_per_night, 2, ',', ' ') }} €</td>
                                <td>
                                    @if ($room->status === 'available')
                                        <span class="badge badge-green">Disponible</span>
                                    @elseif ($room->status === 'occupied')
                                        <span class="badge badge-amber">Occupée</span>
                                    @else
                                        <span class="badge badge-red">Maintenance</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('rooms.edit', $room) }}" class="btn btn-ghost btn-sm">Modifier</a>
                                        <form class="inline-form" method="POST" action="{{ route('rooms.destroy', $room) }}" onsubmit="return confirm('Supprimer cette chambre ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
