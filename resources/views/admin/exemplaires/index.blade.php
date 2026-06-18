@extends('layouts.admin')
@section('title', 'Liste des Exemplaires')
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Liste des Exemplaires</h1>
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
    <a href="{{ route('exemplaires.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i>Nouveau exemplaire</a>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Tous les Exemplaires</h6>
        </div>
        <div class="card-body">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                        <tr>
                            <th>Code</th>
                            <th>Titre du Livre</th>
                            <th>Etat</th>
                            <th>Nombre d'exemplaires</th>
                            <th>Actions</th>
                        </tr>
                 </thead>
                <tbody>
                        @foreach($exemplaires as $exemplaire)
                            <tr>
                                <td>{{ $exemplaire->code }}</td>
                                <td>{{ $exemplaire->titre }}</td>
                                <td>
                                    @if($exemplaire->etat == 0)
                                        <span class="badge badge-success">Bon état</span>
                                    @else
                                        <span class="badge badge-danger">Mauvais état</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-primary">
                                        {{ $nombreExemplaires[$exemplaire->livre_id] ?? 0 }} exemplaire(s)
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('exemplaires.edit', $exemplaire->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                                    <form action="{{ route('exemplaires.delete', $exemplaire->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger text-white mr-2">
                                            <i class="fas fa-fw fa-trash"></i>
                                        </button>
                                    </form>
                                    <a href="" class="btn btn-sm btn-secondary text-white">
                                        <i class="fas fa-fw fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
                            