@extends('layouts.app')

@section('title', 'Réservations')

@section('content')
    <div class="page-header">
        <div>
            <p class="page-kicker">Planning</p>
            <h1 class="page-title">Réservations</h1>
            <p class="page-subtitle">Suivez les arrivées, les départs et les séjours.</p>
        </div>
        <a href="{{ route('reservations.create') }}" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Nouvelle réservation
        </a>
    </div>

    <div class="panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Toutes les réservations</h2>
                <p class="panel-subtitle">{{ $reservations->count() }} réservation(s) enregistrée(s)</p>
            </div>
        </div>

        @if ($reservations->isEmpty())
            <div class="empty-state">
                <p class="empty-state-title">Aucune réservation</p>
                <p>Enregistrez une première réservation pour commencer le suivi.</p>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Chambre</th>
                            <th>Arrivée</th>
                            <th>Départ</th>
                            <th>Nuits</th>
                            <th>Statut</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reservations as $reservation)
                            <tr>
                                <td>
                                    <div class="td-strong">{{ $reservation->guest_name }}</div>
                                    @if ($reservation->guest_phone)
                                        <div style="font-size: 12px; color: var(--ink-faint); margin-top: 3px;">{{ $reservation->guest_phone }}</div>
                                    @endif
                                </td>
                                <td class="td-muted">Ch. {{ $reservation->room->number }} — {{ $reservation->room->name }}</td>
                                <td class="td-muted">{{ $reservation->check_in->format('d/m/Y') }}</td>
                                <td class="td-muted">{{ $reservation->check_out->format('d/m/Y') }}</td>
                                <td class="td-muted">{{ $reservation->nights }}</td>
                                <td>
                                    @if ($reservation->status === 'confirmed')
                                        <span class="badge badge-green">Confirmée</span>
                                    @elseif ($reservation->status === 'pending')
                                        <span class="badge badge-amber">En attente</span>
                                    @else
                                        <span class="badge badge-gray">Annulée</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('reservations.edit', $reservation) }}" class="btn btn-ghost btn-sm">Modifier</a>
                                        <form class="inline-form" method="POST" action="{{ route('reservations.destroy', $reservation) }}" onsubmit="return confirm('Supprimer cette réservation ?');">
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
