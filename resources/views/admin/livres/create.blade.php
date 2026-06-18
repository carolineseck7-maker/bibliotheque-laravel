@extends('layouts.admin')
@section('title', 'Ajouter un Livre')
@section('content')
<div class="container-fluid">
    <!-- Alert d'erreur -->
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <h2 class="fs-5">Ajouter un nouveau livre</h2>
    <form action="{{ route('livres.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="titre" class="form-label">Titre</label>
            <input type="text" class="form-control" id="titre" name="titre" placeholder="Entrez le titre du livre">
            @error('titre')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="auteur" class="form-label">Auteur</label>
            <input type="text" class="form-control" id="auteur" name="auteur" placeholder="Entrez le nom de l'auteur">
            @error('auteur')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="annee_publication" class="form-label">Année de Publication</label>
            <input type="text" class="form-control" id="annee_publication" name="annee_publication" placeholder="Entrez l'année de publication">
            @error('annee_publication')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="genre" class="form-label">Genre</label>
            <input type="text" class="form-control" id="genre" name="genre" placeholder="Entrez le genre du livre">
            @error('genre')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3" placeholder="Entrez une description du livre"></textarea>
            @error('description')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Image</label>
            <div class="input-group mb-3">
                <input type="file" class="form-control" id="image" name="image">
            </div>
            @error('image')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
        <button type="submit" class="btn btn-primary">Créer</button>
        </div>
    </form>
    
</div>
@endsection
