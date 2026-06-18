@extends('layouts.admin')
@section('title', 'Liste des Livres')
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Liste des Livres</h1>
    <div class="">
        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
    </div>
         <!-- Alert d'erreur-->
    <div class="">
        @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif
    </div>
    <a href="{{ route('livres.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i>Nouveau livre</a>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Tous les Livres</h6>
        </div>
        <div class="card-body">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Auteur</th>
                        <th>Année de Publication</th>
                        <th>Genre</th>
                        <th>Description</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($livres as $livre)
                        <tr>
                            <td>{{ $livre->titre }}</td>
                            <td>{{ $livre->auteur }}</td>
                            <td>{{ $livre->annee_publication }}</td>
                            <td>{{ $livre->genre }}</td>
                            <td>{{ $livre->description }}</td>
                            <td>@if($livre->image)
                                    <img src="{{ asset('storage/' . $livre->image) }}" alt="Couverture">
                                @else
                                    <p>Pas d'image</p>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('livres.edit', $livre->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                                <form action="{{ route('livres.delete', $livre->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger text-white mr-2">
                                <i class="fas fa-fw fa-trash"></i>
                            </button>
                        </form>
                        <a href="" class="btn btn-sm btn-secondary text-white">
                            <i class="fas fa-fw fa-eye"></i>
                        </a>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection