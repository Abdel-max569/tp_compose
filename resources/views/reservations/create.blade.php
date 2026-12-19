@extends('layouts.app')

@section('title', 'Nouvelle réservation')

@section('content')
    <div class="page-header">
        <div>
            <p class="page-kicker">Planning</p>
            <h1 class="page-title">Nouvelle réservation</h1>
            <p class="page-subtitle">Ajoutez un séjour et associez-le à une chambre.</p>
        </div>
    </div>

    <div class="panel">
        <div class="panel-body">
            @if ($rooms->isEmpty())
                <div class="empty-state" style="padding: 24px 0;">
                    <p class="empty-state-title">Aucune chambre disponible</p>
                    <p>Vous devez d'abord <a href="{{ route('rooms.create') }}" class="link-muted">ajouter une chambre</a> avant de créer une réservation.</p>
                </div>
            @else
                <form method="POST" action="{{ route('reservations.store') }}">
                    @include('reservations._form', ['submitLabel' => 'Enregistrer la réservation'])
                </form>
            @endif
        </div>
    </div>
@endsection
