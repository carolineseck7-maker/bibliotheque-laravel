@extends('layouts.admin')
@section('title', 'Modifier les informations d\'un Livre')
@section('content')
<div class="container-fluid">
    <!-- Alert d'erreur -->
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <h2 class="fs-5">Modifier les informations d'un Livre</h2>
    <form action="{{ route('livres.update', ['id' => $livre->id]) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="titre" class="form-label">Titre</label>
            <input type="text" class="form-control" id="titre" name="titre" placeholder="Entrez le titre" value="{{$livre->titre}}">
            @error('titre')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="nom" class="form-label">Auteur</label>
            <input type="text" class="form-control" id="auteur" name="auteur" placeholder="Entrez l'auteur" value="{{$livre->auteur}}">
            @error('auteur')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="annee_publication" class="form-label">Année de Publication</label>
            <input type="text" class="form-control" id="annee_publication" name="annee_publication" placeholder="Entrez l'année de publication" value="{{$livre->annee_publication}}">
            @error('annee_publication')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="genre" class="form-label">Genre</label>
            <input type="text" class="form-control" id="genre" name="genre" placeholder="Entrez le genre" value="{{$livre->genre}}">
            @error('genre')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <input type="text" class="form-control" id="description" name="description" placeholder="Entrez la description" value="{{$livre->description}}">
            @error('description')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Image</label>
           <div class="input-group mb-3">
            <input type="file" class="form-control" id="inputGroupFile02" value="{{$livre->image}}">
            @error('image')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
        <button type="submit" class="btn btn-warning">Modifier</button>
        </div>
    </form>
    
</div>
@endsection
