@extends('layouts.app')

@section('title', 'Ajouter une chambre')

@section('content')
    <div class="page-header">
        <div>
            <p class="page-kicker">Hébergement</p>
            <h1 class="page-title">Ajouter une chambre</h1>
            <p class="page-subtitle">Renseignez les informations de la nouvelle chambre.</p>
        </div>
    </div>

    <div class="panel">
        <div class="panel-body">
            <form method="POST" action="{{ route('rooms.store') }}">
                @include('rooms._form', ['submitLabel' => 'Enregistrer la chambre'])
            </form>
        </div>
    </div>
@endsection
