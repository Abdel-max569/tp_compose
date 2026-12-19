@extends('layouts.app')

@section('title', 'Modifier la chambre')

@section('content')
    <div class="page-header">
        <div>
            <p class="page-kicker">Hébergement</p>
            <h1 class="page-title">Modifier la chambre</h1>
            <p class="page-subtitle">Mettez à jour les informations de la chambre {{ $room->number }}.</p>
        </div>
    </div>

    <div class="panel">
        <div class="panel-body">
            <form method="POST" action="{{ route('rooms.update', $room) }}">
                @method('PUT')
                @include('rooms._form', ['submitLabel' => 'Mettre à jour'])
            </form>
        </div>
    </div>
@endsection
