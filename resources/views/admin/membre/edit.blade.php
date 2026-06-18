@extends('layouts.admin')
@section('title', 'Modifier les informations d\'un Membre')
@section('content')
<div class="container-fluid">
    <!-- Alert d'erreur -->
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <h2 class="fs-5">Modifier les informations d'un Membre</h2>
    <form action="{{ route('membre.update', ['id' => $membre->id]) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" class="form-control" id="prenom" name="prenom" placeholder="Entrez votre prénom" value="{{$membre->prenom}}">
            @error('prenom')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom" placeholder="Entrez votre nom" value="{{$membre->nom}}">
            @error('nom')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="telephone" class="form-label">Téléphone</label>
            <input type="text" class="form-control" id="telephone" name="telephone" placeholder="Entrez votre numéro de téléphone" value="{{$membre->telephone}}">
            @error('telephone')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="adresse" class="form-label">Adresse</label>
            <input type="text" class="form-control" id="adresse" name="adresse" placeholder="Entrez votre adresse" value="{{$membre->adresse}}">
        </div>
        <div class="mb-3">
        <button type="submit" class="btn btn-warning">Modifier</button>
        </div>
    </form>
    
</div>
@endsection
