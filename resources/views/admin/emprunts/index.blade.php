@extends('layouts.admin')
@section('title', 'Liste des Emprunts')
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Liste des Emprunts</h1>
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
    <a href="{{ route('emprunts.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i>Nouvel Emprunt</a>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Tous les Emprunts</h6>
        </div>
        <div class="card-body">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                        <tr>
                            <th>Exemplaire</th>
                            <th>Membre</th>
                            <th>Date Emprunt</th>
                            <th>Date Retour Prévue</th>
                            <th>Date Retour</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                 </thead>
                <tbody>
                        @foreach($emprunts as $emprunt)
                            <tr>
                                <td>{{ $emprunt->exemplaire_code }}</td>
                                    <td>{{ $emprunt->membre_prenom }} {{ $emprunt->membre_nom }}</td>
                                    <td>{{ $emprunt->date_emprunt }}</td>
                                    <td>{{ $emprunt->date_retour_prevue }}</td>
                                    <td>{{ $emprunt->date_retour }}</td>
                                    <td>  
                                        @if($emprunt->statut == 1)
                                            <span class="badge badge-success">Terminé</span>
                                        @else
                                            <span class="badge badge-warning">En cours</span>
                                        @endif
                                    </td>
                                <td>
                                    <a href="{{ route('emprunts.edit', ['id' => $emprunt->id]) }}" class="btn btn-warning btn-sm">Modifier</a>
                                    <form action="{{route('emprunts.delete',['id'=>$emprunt->id]) }}" method="POST" style="display:inline;">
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
                            