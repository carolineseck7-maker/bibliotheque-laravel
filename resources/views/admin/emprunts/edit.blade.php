@extends('layouts.admin')
@section('title', 'Modifier les informations d\'un Exemplaire')
@section('content')
<div class="container-fluid">
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <h2 class="fs-5">Modifier les informations d'un Emprunt</h2>
    <form action="{{ route('emprunts.update', ['id' => $emprunt->id]) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for ="date_emprunt" class="form-label">Date d'Emprunt</label>
            <input type="date" class="form-control" id="date_emprunt" name="date_emprunt" value="{{ $emprunt->date_emprunt }}">
            @error('date_emprunt')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for ="date_retour_prevue" class="form-label">Date de Retour Prevue</label>
            <input type="date" class="form-control" id="date_retour_prevue" name="date_retour_prevue" value="{{ $emprunt->date_retour_prevue }}">
            @error('date_retour_prevue')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for ="date_retour" class="form-label">Date de Retour</label>
            <input type="date" class="form-control" id="date_retour" name="date_retour" value="{{ $emprunt->date_retour }}">
            @error('date_retour')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for ="statut" class="form_label">Statut</label>
            <select class="form-control" id="statut" name="statut">
                <option value="1" {{ $emprunt->statut == 1 ? 'selected' : '' }}>Terminé</option>
                <option value="0" {{ $emprunt->statut == 0 ? 'selected' : '' }}>En cours</option>
            </select>
            @error('statut')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <button type = "submit" class = "btn btn-warning">Modifier</button>
        </div>
    </form>
</div>
@endsection 