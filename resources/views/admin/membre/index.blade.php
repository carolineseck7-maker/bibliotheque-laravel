@extends('layouts.admin')
@section('title', 'Liste des Livres')
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Liste des Membres</h1>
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
    <a href="{{ route('membre.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i>Nouveau membre</a>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Tous les Membres</h6>
        </div>
        <div class="card-body">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Téléphone</th>
                        <th>Adresse</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($membres as $membre)
                        <tr>
                            <td>{{ $membre->code }}</td>
                            <td>{{ $membre->nom }}</td>
                            <td>{{ $membre->prenom }}</td>
                            <td>{{ $membre->telephone }}</td>
                            <td>{{ $membre->adresse }}</td>
                            <td>
                                <a href="{{ route('membre.edit', $membre->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                                <form action="{{ route('membre.delete', $membre->id) }}" method="POST" style="display:inline;">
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