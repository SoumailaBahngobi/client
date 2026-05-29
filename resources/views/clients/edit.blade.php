{{-- resources/views/clients/edit.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3>Modifier le Client</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('clients.update', $client) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="type" class="form-label">Type *</label>
                                <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
                                    <option value="">Sélectionnez</option>
                                    <option value="particulier" {{ old('type', $client->type) == 'particulier' ? 'selected' : '' }}>Particulier</option>
                                    <option value="entreprise" {{ old('type', $client->type) == 'entreprise' ? 'selected' : '' }}>Entreprise</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nom" class="form-label">Nom *</label>
                                <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom', $client->nom) }}" required>
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $client->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="telephone" class="form-label">Téléphone *</label>
                                <input type="text" name="telephone" id="telephone" class="form-control @error('telephone') is-invalid @enderror" value="{{ old('telephone', $client->telephone) }}" required>
                                @error('telephone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Adresse de facturation</label>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="adresse_facturation" class="form-label">Adresse *</label>
                                <textarea name="adresse_facturation" id="adresse_facturation" rows="2" class="form-control @error('adresse_facturation') is-invalid @enderror" required>{{ old('adresse_facturation', $client->adresse_facturation) }}</textarea>
                                @error('adresse_facturation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="ville_facturation" class="form-label">Ville *</label>
                                <input type="text" name="ville_facturation" id="ville_facturation" class="form-control @error('ville_facturation') is-invalid @enderror" value="{{ old('ville_facturation', $client->ville_facturation) }}" required>
                                @error('ville_facturation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="code_postal_facturation" class="form-label">Code Postal *</label>
                                <input type="text" name="code_postal_facturation" id="code_postal_facturation" class="form-control @error('code_postal_facturation') is-invalid @enderror" value="{{ old('code_postal_facturation', $client->code_postal_facturation) }}" required>
                                @error('code_postal_facturation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="pays_facturation" class="form-label">Pays *</label>
                                <input type="text" name="pays_facturation" id="pays_facturation" class="form-control @error('pays_facturation') is-invalid @enderror" value="{{ old('pays_facturation', $client->pays_facturation) }}" required>
                                @error('pays_facturation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Adresse de livraison (Optionnelle)</label>
                        <div class="form-check mb-2">
                            <input type="checkbox" id="same_address" class="form-check-input">
                            <label for="same_address" class="form-check-label">Identique à l'adresse de facturation</label>
                        </div>
                    </div>

                    <div id="delivery_address">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="adresse_livraison" class="form-label">Adresse</label>
                                    <textarea name="adresse_livraison" id="adresse_livraison" rows="2" class="form-control">{{ old('adresse_livraison', $client->adresse_livraison) }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="ville_livraison" class="form-label">Ville</label>
                                    <input type="text" name="ville_livraison" id="ville_livraison" class="form-control" value="{{ old('ville_livraison', $client->ville_livraison) }}">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="code_postal_livraison" class="form-label">Code Postal</label>
                                    <input type="text" name="code_postal_livraison" id="code_postal_livraison" class="form-control" value="{{ old('code_postal_livraison', $client->code_postal_livraison) }}">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="pays_livraison" class="form-label">Pays</label>
                                    <input type="text" name="pays_livraison" id="pays_livraison" class="form-control" value="{{ old('pays_livraison', $client->pays_livraison) }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="numero_ifu" class="form-label">Numéro IFU</label>
                                <input type="text" name="numero_ifu" id="numero_ifu" class="form-control" value="{{ old('numero_ifu', $client->numero_ifu) }}">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="numero_tva" class="form-label">Numéro TVA</label>
                                <input type="text" name="numero_tva" id="numero_tva" class="form-control" value="{{ old('numero_tva', $client->numero_tva) }}">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="devise" class="form-label">Devise</label>
                                <select name="devise" id="devise" class="form-control">
                                    <option value="XOF" {{ old('devise', $client->devise) == 'XOF' ? 'selected' : '' }}>XOF - Franc CFA</option>
                                    <option value="EUR" {{ old('devise', $client->devise) == 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                                    <option value="USD" {{ old('devise', $client->devise) == 'USD' ? 'selected' : '' }}>USD - Dollar US</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="delai_paiement" class="form-label">Délai de paiement (jours)</label>
                                <input type="number" name="delai_paiement" id="delai_paiement" class="form-control" value="{{ old('delai_paiement', $client->delai_paiement) }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="mode_paiement_prefere" class="form-label">Mode de paiement préféré</label>
                                <select name="mode_paiement_prefere" id="mode_paiement_prefere" class="form-control">
                                    <option value="">Sélectionnez</option>
                                    <option value="especes" {{ old('mode_paiement_prefere', $client->mode_paiement_prefere) == 'especes' ? 'selected' : '' }}>Espèces</option>
                                    <option value="cheque" {{ old('mode_paiement_prefere', $client->mode_paiement_prefere) == 'cheque' ? 'selected' : '' }}>Chèque</option>
                                    <option value="virement" {{ old('mode_paiement_prefere', $client->mode_paiement_prefere) == 'virement' ? 'selected' : '' }}>Virement</option>
                                    <option value="carte" {{ old('mode_paiement_prefere', $client->mode_paiement_prefere) == 'carte' ? 'selected' : '' }}>Carte bancaire</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Mettre à jour
                        </button>
                        <a href="{{ route('clients.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('same_address').addEventListener('change', function() {
    if(this.checked) {
        document.getElementById('adresse_livraison').value = document.getElementById('adresse_facturation').value;
        document.getElementById('ville_livraison').value = document.getElementById('ville_facturation').value;
        document.getElementById('code_postal_livraison').value = document.getElementById('code_postal_facturation').value;
        document.getElementById('pays_livraison').value = document.getElementById('pays_facturation').value;
    }
});
</script>
@endpush
@endsection