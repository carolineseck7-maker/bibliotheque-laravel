@extends('layouts.admin')
@section('title', 'Ajouter un Emprunt')
@section('content')
<div class="container-fluid">
    <!-- Alert d'erreur -->
    @if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <p class="mb-0">{{ $error }}</p>
        @endforeach
    </div>
@endif
    <h2 class="fs-5">Ajouter un Emprunt</h2>
    <form action="{{ route('emprunts.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="statut" class="form-label">Statut</label>
            <select class="form-control" id="statut" name="statut">
                <option value="0">En cours</option>
                <option value="1">Terminé</option>
             </select>
            @error('statut')
            <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="exemplaires_id" class="form-label">Exemplaire</label>
            <select class="form-control" id="exemplaires_id" name="exemplaires_id">
                <option value="">-- Sélectionnez un exemplaire --</option>
                @foreach($exemplaires as $exemplaire)
                    <option value="{{ $exemplaire->id }}">{{ $exemplaire->code}}</option>
                @endforeach
            </select>
            @error('exemplaires_id')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="membre_id" class="form-label">Membre</label>
            <select class="form-control" id="membre_id" name="membre_id">
                <option value="">-- Sélectionnez un membre --</option>
                @foreach($membres as $membre)
                    <option value="{{ $membre->id }}">{{ $membre->nom }} {{ $membre->prenom }}</option>
                @endforeach
            </select>
            @error('membre_id')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="date_emprunt" class="form-label">Date d'emprunt</label>
            <input type="date" class="form-control" id="date_emprunt" name="date_emprunt" placeholder="Entrez la date d'emprunt">
            @error('date_emprunt')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="date_retour" class="form-label">Date de retour prévue</label>
            <input type="date" class="form-control" id="date_retour_prevue" name="date_retour_prevue" placeholder="Entrez la date de retour prévue">
            @error('date_retour_prevue')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="date_retour" class="form-label">Date de retour</label>
            <input type="date" class="form-control" id="date_retour" name="date_retour" placeholder="Entrez la date de retour">
            @error('date_retour')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Créer</button>
        </div>
    </form>
</div>
@endsection