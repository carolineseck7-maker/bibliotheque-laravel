@extends('layouts.admin')
@section('title', 'Modifier les informations d\'un Exemplaire')
@section('content')
<div class="container-fluid">
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <h2 class="fs-5">Modifier les informations d'un Exemplaire</h2>
    <form action="{{ route('exemplaires.update', ['id' => $exemplaire->id]) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="livre_id" class="form-label">Titre du Livre</label>
            <select class="form-control" id="livre_id" name="livre_id">
                <option value="">-- Sélectionnez un livre --</option>
                @foreach($livres as $livre)
                    <option value="{{ $livre->id }}" {{ $exemplaire->livre_id == $livre->id ? 'selected' : '' }}>
                        {{ $livre->titre }}
                    </option>
                @endforeach
            </select>
            @error('livre_id')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="etat" class="form-label">État</label>
            <select class="form-control" id="etat" name="etat">
                <option value="0" {{ $exemplaire->etat == 0 ? 'selected' : '' }}>Bon état</option>
                <option value="1" {{ $exemplaire->etat == 1 ? 'selected' : '' }}>Mauvais état</option>
            </select>
            @error('etat')
                <small class="alert alert-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-warning">Modifier</button>
        </div>
    </form>
</div>
@endsection