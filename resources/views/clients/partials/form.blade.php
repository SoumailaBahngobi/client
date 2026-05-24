{{-- resources/views/clients/partials/form.blade.php --}}
<div x-data="clientForm()" x-init="init()">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Type de client -->
        <div class="col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Type de client *</label>
            <div class="flex space-x-4">
                <label class="inline-flex items-center">
                    <input type="radio" name="type" value="particulier" x-model="type" class="form-radio text-blue-600" @change="toggleType">
                    <span class="ml-2">Particulier</span>
                </label>
                <label class="inline-flex items-center">
                    <input type="radio" name="type" value="entreprise" x-model="type" class="form-radio text-blue-600" @change="toggleType">
                    <span class="ml-2">Entreprise</span>
                </label>
            </div>
            @error('type')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Informations générales -->
        <div class="col-span-2">
            <h3 class="text-lg font-semibold text-gray-800 mb-3 border-b pb-2">
                <i class="fas fa-info-circle text-blue-600 mr-2"></i>Informations générales
            </h3>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Nom *</label>
            <input type="text" name="nom" value="{{ old('nom', $client->nom ?? '') }}" required
                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            @error('nom')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
            <input type="email" name="email" value="{{ old('email', $client->email ?? '') }}" required
                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
            <input type="tel" name="telephone" value="{{ old('telephone', $client->telephone ?? '') }}"
                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            @error('telephone')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div x-show="type === 'entreprise'">
            <label class="block text-sm font-medium text-gray-700 mb-2">Numéro IFU *</label>
            <input type="text" name="numero_ifu" value="{{ old('numero_ifu', $client->numero_ifu ?? '') }}"
                   :required="type === 'entreprise'"
                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            <p class="text-xs text-gray-500 mt-1">Identifiant Fiscal Unique</p>
            @error('numero_ifu')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div x-show="type === 'entreprise'">
            <label class="block text-sm font-medium text-gray-700 mb-2">Numéro TVA</label>
            <input type="text" name="numero_tva" value="{{ old('numero_tva', $client->numero_tva ?? '') }}"
                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            @error('numero_tva')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Adresse de facturation -->
        <div class="col-span-2">
            <h3 class="text-lg font-semibold text-gray-800 mb-3 border-b pb-2 mt-4">
                <i class="fas fa-address-card text-blue-600 mr-2"></i>Adresse de facturation
            </h3>
        </div>

        <div class="col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Adresse *</label>
            <input type="text" name="adresse_facturation" value="{{ old('adresse_facturation', $client->adresse_facturation ?? '') }}" required
                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            @error('adresse_facturation')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Ville *</label>
            <input type="text" name="ville_facturation" value="{{ old('ville_facturation', $client->ville_facturation ?? '') }}" required
                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            @error('ville_facturation')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Code postal</label>
            <input type="text" name="code_postal_facturation" value="{{ old('code_postal_facturation', $client->code_postal_facturation ?? '') }}"
                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            @error('code_postal_facturation')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Pays *</label>
            <select name="pays_facturation" required class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                <option value="">Sélectionner un pays</option>
                <option value="Togo" {{ old('pays_facturation', $client->pays_facturation ?? '') == 'Togo' ? 'selected' : '' }}>Togo</option>
                <option value="Bénin" {{ old('pays_facturation', $client->pays_facturation ?? '') == 'Bénin' ? 'selected' : '' }}>Bénin</option>
                <option value="Côte d'Ivoire" {{ old('pays_facturation', $client->pays_facturation ?? '') == "Côte d'Ivoire" ? 'selected' : '' }}>Côte d'Ivoire</option>
                <option value="Sénégal" {{ old('pays_facturation', $client->pays_facturation ?? '') == 'Sénégal' ? 'selected' : '' }}>Sénégal</option>
                <option value="France" {{ old('pays_facturation', $client->pays_facturation ?? '') == 'France' ? 'selected' : '' }}>France</option>
            </select>
            @error('pays_facturation')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Adresse de livraison -->
        <div class="col-span-2">
            <div class="flex items-center mb-3">
                <input type="checkbox" id="sameAddress" x-model="sameAddress" class="form-checkbox text-blue-600">
                <label for="sameAddress" class="ml-2 text-sm text-gray-700">L'adresse de livraison est identique à l'adresse de facturation</label>
            </div>
        </div>

        <div x-show="!sameAddress" class="col-span-2">
            <h3 class="text-lg font-semibold text-gray-800 mb-3 border-b pb-2">
                <i class="fas fa-truck text-blue-600 mr-2"></i>Adresse de livraison
            </h3>
        </div>

        <div x-show="!sameAddress" class="col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Adresse</label>
            <input type="text" name="adresse_livraison" value="{{ old('adresse_livraison', $client->adresse_livraison ?? '') }}"
                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div x-show="!sameAddress">
            <label class="block text-sm font-medium text-gray-700 mb-2">Ville</label>
            <input type="text" name="ville_livraison" value="{{ old('ville_livraison', $client->ville_livraison ?? '') }}"
                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div x-show="!sameAddress">
            <label class="block text-sm font-medium text-gray-700 mb-2">Code postal</label>
            <input type="text" name="code_postal_livraison" value="{{ old('code_postal_livraison', $client->code_postal_livraison ?? '') }}"
                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div x-show="!sameAddress">
            <label class="block text-sm font-medium text-gray-700 mb-2">Pays</label>
            <select name="pays_livraison" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                <option value="">Sélectionner un pays</option>
                <option value="Togo" {{ old('pays_livraison', $client->pays_livraison ?? '') == 'Togo' ? 'selected' : '' }}>Togo</option>
                <option value="Bénin" {{ old('pays_livraison', $client->pays_livraison ?? '') == 'Bénin' ? 'selected' : '' }}>Bénin</option>
                <option value="Côte d'Ivoire" {{ old('pays_livraison', $client->pays_livraison ?? '') == "Côte d'Ivoire" ? 'selected' : '' }}>Côte d'Ivoire</option>
            </select>
        </div>

        <!-- Paramètres de facturation -->
        <div class="col-span-2">
            <h3 class="text-lg font-semibold text-gray-800 mb-3 border-b pb-2 mt-4">
                <i class="fas fa-chart-line text-blue-600 mr-2"></i>Paramètres de facturation
            </h3>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Devise</label>
            <select name="devise" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                <option value="XOF" {{ old('devise', $client->devise ?? '') == 'XOF' ? 'selected' : '' }}>XOF - Franc CFA</option>
                <option value="EUR" {{ old('devise', $client->devise ?? '') == 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                <option value="USD" {{ old('devise', $client->devise ?? '') == 'USD' ? 'selected' : '' }}>USD - Dollar US</option>
            </select>
            @error('devise')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Délai de paiement (jours)</label>
            <input type="number" name="delai_paiement" value="{{ old('delai_paiement', $client->delai_paiement ?? 30) }}"
                   min="0" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            <p class="text-xs text-gray-500 mt-1">Délai par défaut pour les factures</p>
            @error('delai_paiement')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Mode de paiement préféré</label>
            <select name="mode_paiement_prefere" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                <option value="">Non spécifié</option>
                <option value="virement" {{ old('mode_paiement_prefere', $client->mode_paiement_prefere ?? '') == 'virement' ? 'selected' : '' }}>Virement bancaire</option>
                <option value="cheque" {{ old('mode_paiement_prefere', $client->mode_paiement_prefere ?? '') == 'cheque' ? 'selected' : '' }}>Chèque</option>
                <option value="especes" {{ old('mode_paiement_prefere', $client->mode_paiement_prefere ?? '') == 'especes' ? 'selected' : '' }}>Espèces</option>
                <option value="carte" {{ old('mode_paiement_prefere', $client->mode_paiement_prefere ?? '') == 'carte' ? 'selected' : '' }}>Carte bancaire</option>
                <option value="mobile" {{ old('mode_paiement_prefere', $client->mode_paiement_prefere ?? '') == 'mobile' ? 'selected' : '' }}>Paiement mobile</option>
            </select>
            @error('mode_paiement_prefere')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>
<!-----------
@push('scripts')
<script>
    function clientForm() {
        return {
            type: '{{ old('type', $client->type ?? 'particulier') }}',
            sameAddress: {{ old('adresse_livraison', $client->adresse_livraison ?? '') ? 'false' : 'true' }},
            
            init() {
                this.toggleType();
            },
            
            toggleType() {
                // Logique supplémentaire si nécessaire
            }
        }
    }
</script>
@endpush