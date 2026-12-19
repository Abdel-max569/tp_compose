@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
    <div class="page-header">
        <div>
            <p class="page-kicker">Vue d'ensemble</p>
            <h1 class="page-title">Tableau de bord</h1>
            <p class="page-subtitle">L'activité de l'hôtel en un coup d'œil.</p>
        </div>
        <a href="{{ route('reservations.create') }}" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Nouvelle réservation
        </a>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <p class="stat-label">
                <span>Chambres au total</span>
                <span class="stat-dot"></span>
            </p>
            <p class="stat-value">{{ $totalRooms }}</p>
            <p class="stat-meta">Dans l'établissement</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">
                <span>Disponibles</span>
                <span class="stat-dot green"></span>
            </p>
            <p class="stat-value">{{ $availableRooms }}</p>
            <p class="stat-meta">Prêtes à accueillir</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">
                <span>Occupées</span>
                <span class="stat-dot amber"></span>
            </p>
            <p class="stat-value">{{ $occupiedRooms }}</p>
            <p class="stat-meta">En ce moment</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">
                <span>Maintenance</span>
                <span class="stat-dot red"></span>
            </p>
            <p class="stat-value">{{ $maintenanceRooms }}</p>
            <p class="stat-meta">Hors service temporaire</p>
        </div>
    </div>

    <div class="section-grid">
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Réservations récentes</h2>
                    <p class="panel-subtitle">Les dernières réservations enregistrées.</p>
                </div>
                <a href="{{ route('reservations.index') }}" class="link-muted">Tout voir</a>
            </div>
            @if ($recentReservations->isEmpty())
                <div class="empty-state">
                    <p class="empty-state-title">Aucune réservation pour le moment</p>
                    <p>Les nouvelles réservations apparaîtront ici.</p>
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
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentReservations as $reservation)
                                <tr>
                                    <td class="td-strong">{{ $reservation->guest_name }}</td>
                                    <td class="td-muted">Ch. {{ $reservation->room->number }} — {{ $reservation->room->name }}</td>
                                    <td class="td-muted">{{ $reservation->check_in->format('d/m/Y') }}</td>
                                    <td class="td-muted">{{ $reservation->check_out->format('d/m/Y') }}</td>
                                    <td>
                                        @if ($reservation->status === 'confirmed')
                                            <span class="badge badge-green">Confirmée</span>
                                        @elseif ($reservation->status === 'pending')
                                            <span class="badge badge-amber">En attente</span>
                                        @else
                                            <span class="badge badge-gray">Annulée</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="panel">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Aperçu des chambres</h2>
                    <p class="panel-subtitle">État rapide par chambre.</p>
                </div>
                <a href="{{ route('rooms.index') }}" class="link-muted">Gérer</a>
            </div>
            <div class="panel-body">
                @if ($rooms->isEmpty())
                    <div class="empty-state" style="padding: 24px 0;">
                        <p class="empty-state-title">Aucune chambre</p>
                        <p>Ajoutez votre première chambre pour commencer.</p>
                    </div>
                @else
                    <div class="room-grid">
                        @foreach ($rooms->take(6) as $room)
                            <div class="room-tile">
                                <div class="room-tile-top">
                                    <div>
                                        <p class="room-tile-num">Chambre {{ $room->number }}</p>
                                        <p class="room-tile-name">{{ $room->name }}</p>
                                    </div>
                                    @if ($room->status === 'available')
                                        <span class="badge badge-green">Libre</span>
                                    @elseif ($room->status === 'occupied')
                                        <span class="badge badge-amber">Occupée</span>
                                    @else
                                        <span class="badge badge-red">Maintenance</span>
                                    @endif
                                </div>
                                <div class="room-tile-meta">{{ $room->type_label }} · {{ $room->capacity }} pers. · {{ number_format($room->price_per_night, 0, ',', ' ') }} €/nuit</div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div style="margin-top: 20px; padding-top: 18px; border-top: 1px solid var(--line-light); display: flex; gap: 20px; flex-wrap: wrap;">
                    <div>
                        <div style="font-size: 12px; color: var(--ink-faint); margin-bottom: 4px;">Arrivées aujourd'hui</div>
                        <div style="font-size: 20px; font-family: 'Instrument Serif', Georgia, serif; color: var(--ink);">{{ $todayArrivals }}</div>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: var(--ink-faint); margin-bottom: 4px;">Départs aujourd'hui</div>
                        <div style="font-size: 20px; font-family: 'Instrument Serif', Georgia, serif; color: var(--ink);">{{ $todayDepartures }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
