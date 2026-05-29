@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3>Détails du Client</h3>
                <div>
                    <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <a href="{{ route('clients.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">ID</th>
                                <td>{{ $client->id }}</td>
                            </tr>
                            <tr>
                                <th>Type</th>
                                <td>
                                    @if($client->type == 'entreprise')
                                        <span class="badge bg-primary">Entreprise</span>
                                    @else
                                        <span class="badge bg-info">Particulier</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Nom</th>
                                <td>{{ $client->nom }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $client->email }}</td>
                            </tr>
                            <tr>
                                <th>Téléphone</th>
                                <td>{{ $client->telephone }}</td>
                            </tr>
                            <tr>
                                <th>IFU</th>
                                <td>{{ $client->numero_ifu ?? 'Non renseigné' }}</td>
                            </tr>
                            <tr>
                                <th>TVA</th>
                                <td>{{ $client->numero_tva ?? 'Non renseigné' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Devise</th>
                                <td>{{ $client->devise }}</td>
                            </tr>
                            <tr>
                                <th>Délai paiement</th>
                                <td>{{ $client->delai_paiement }} jours</td>
                            </tr>
                            <tr>
                                <th>Mode paiement</th>
                                <td>{{ $client->mode_paiement_prefere ?? 'Non renseigné' }}</td>
                            </tr>
                            <tr>
                                <th>Date création</th>
                                <td>{{ $client->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Dernière modification</th>
                                <td>{{ $client->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <h5>Adresse de facturation</h5>
                        <div class="card">
                            <div class="card-body">
                                {{ $client->adresse_facturation }}<br>
                                {{ $client->code_postal_facturation }} {{ $client->ville_facturation }}<br>
                                {{ $client->pays_facturation }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5>Adresse de livraison</h5>
                        <div class="card">
                            <div class="card-body">
                                @if($client->adresse_livraison)
                                    {{ $client->adresse_livraison }}<br>
                                    {{ $client->code_postal_livraison }} {{ $client->ville_livraison }}<br>
                                    {{ $client->pays_livraison }}
                                @else
                                    <p class="text-muted">Aucune adresse de livraison renseignée</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection