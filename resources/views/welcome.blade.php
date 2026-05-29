{{-- resources/views/welcome.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12 text-center">
        <div class="jumbotron bg-light p-5 rounded">
            <h1 class="display-4">Bienvenue dans l'application de gestion des clients</h1>
            <p class="lead">Gérez facilement tous vos clients, leurs adresses et informations de facturation.</p>
            <hr class="my-4">
            <p>Accédez à la liste des clients pour commencer la gestion.</p>
            <a class="btn btn-primary btn-lg" href="{{ route('clients.index') }}" role="button">
                <i class="fas fa-users"></i> Voir les clients
            </a>
            <a class="btn btn-success btn-lg" href="{{ route('clients.create') }}" role="button">
                <i class="fas fa-plus"></i> Ajouter un client
            </a>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-chart-line fa-3x text-primary mb-3"></i>
                <h5 class="card-title">Statistiques</h5>
                <p class="card-text">Visualisez vos données clients</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-file-invoice fa-3x text-success mb-3"></i>
                <h5 class="card-title">Facturation</h5>
                <p class="card-text">Gérez la facturation client</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-chart-pie fa-3x text-info mb-3"></i>
                <h5 class="card-title">Rapports</h5>
                <p class="card-text">Générez des rapports personnalisés</p>
            </div>
        </div>
    </div>
</div>
@endsection