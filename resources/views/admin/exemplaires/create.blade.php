@extends('layouts.admin')
@section('title', 'Ajouter un Exemplaire')
@section('content')
<div class="container-fluid">
    <!-- Alert d'erreur -->
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <h2 class="fs-5">Ajouter un Exemplaire</h2>
    <form action="{{ route('exemplaires.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="etat" class="form-label">État</label>
            <select class="form-control" id="etat" name="etat">
                <option value="0">Bon état</option>
                <option value="1">Mauvais état</option>
             </select>
            @error('etat')
            <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="livre_id" class="form-label">Livre</label>
            <select class="form-control" id="livre_id" name="livre_id">
                <option value="">-- Sélectionnez un livre --</option>
                @foreach($livres as $livre)
                    <option value="{{ $livre->id }}">{{ $livre->titre }}</option>
                @endforeach
            </select>
            @error('livre_id')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Créer</button>
        </div>
    </form>
</div>
@endsection