@extends('layouts.app')

@section('title', 'Modifier la réservation')

@section('content')
    <div class="page-header">
        <div>
            <p class="page-kicker">Planning</p>
            <h1 class="page-title">Modifier la réservation</h1>
            <p class="page-subtitle">Mettez à jour les informations du séjour de {{ $reservation->guest_name }}.</p>
        </div>
    </div>

    <div class="panel">
        <div class="panel-body">
            <form method="POST" action="{{ route('reservations.update', $reservation) }}">
                @method('PUT')
                @include('reservations._form', ['submitLabel' => 'Mettre à jour'])
            </form>
        </div>
    </div>
@endsection
