{{-- resources/views/clients/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Détails du Client')

@section('content')
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <!-- En-tête -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
        <div class="flex justify-between items-center">
            <div class="flex items-center">
                <a href="{{ route('clients.index') }}" class="text-white hover:text-blue-200 mr-4">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <h1 class="text-2xl font-bold text-white">
                    <i class="fas fa-user-circle mr-2"></i>
                    Détails du Client
                </h1>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('clients.edit', $client->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg transition">
                    <i class="fas fa-edit mr-2"></i> Modifier
                </a>
                <form action="{{ route('clients.destroy', $client->id) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                        <i class="fas fa-trash mr-2"></i> Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Contenu -->
    <div class="p-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Informations générales -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Carte info client -->
                <div class="border rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3 border-b pb-2">
                        <i class="fas fa-info-circle text-blue-600 mr-2"></i>Informations générales
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs text-gray-500 uppercase">Type</label>
                            <p class="font-medium">
                                @if($client->type === 'entreprise')
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-sm">Entreprise</span>
                                @else
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-sm">Particulier</span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 uppercase">Nom</label>
                            <p class="font-medium">{{ $client->nom }}</p>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 uppercase">Email</label>
                            <p class="font-medium">{{ $client->email }}</p>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 uppercase">Téléphone</label>
                            <p class="font-medium">{{ $client->telephone ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Informations fiscales -->
                @if($client->type === 'entreprise')
                <div class="border rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3 border-b pb-2">
                        <i class="fas fa-building text-blue-600 mr-2"></i>Informations fiscales
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs text-gray-500 uppercase">Numéro IFU</label>
                            <p class="font-medium">{{ $client->numero_ifu ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 uppercase">Numéro TVA</label>
                            <p class="font-medium">{{ $client->numero_tva ?? '-' }}</p>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Adresses -->
                <div class="border rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3 border-b pb-2">
                        <i class="fas fa-map-marker-alt text-blue-600 mr-2"></i>Adresses
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs text-gray-500 uppercase block mb-1">Adresse de facturation</label>
                            <div class="bg-gray-50 p-3 rounded">
                                <p>{{ $client->adresse_facturation }}</p>
                                <p>{{ $client->code_postal_facturation ? $client->code_postal_facturation . ' - ' : '' }}{{ $client->ville_facturation }}</p>
                                <p>{{ $client->pays_facturation }}</p>
                            </div>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 uppercase block mb-1">Adresse de livraison</label>
                            <div class="bg-gray-50 p-3 rounded">
                                @if($client->adresse_livraison)
                                    <p>{{ $client->adresse_livraison }}</p>
                                    <p>{{ $client->code_postal_livraison ? $client->code_postal_livraison . ' - ' : '' }}{{ $client->ville_livraison }}</p>
                                    <p>{{ $client->pays_livraison }}</p>
                                @else
                                    <p class="text-gray-500 italic">Identique à l'adresse de facturation</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar droite -->
            <div class="space-y-6">
                <!-- Carte facturation -->
                <div class="border rounded-lg p-4 bg-blue-50">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3 border-b pb-2">
                        <i class="fas fa-chart-line text-blue-600 mr-2"></i>Paramètres facturation
                    </h3>
                    <div class="space-y-3">
                        <div>
                            <label class="text-xs text-gray-500 uppercase">Devise préférée</label>
                            <p class="font-medium text-lg">{{ $client->devise ?? 'XOF' }}</p>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 uppercase">Délai de paiement</label>
                            <p class="font-medium">{{ $client->delai_paiement ?? 30 }} jours</p>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 uppercase">Mode de paiement préféré</label>
                            <p class="font-medium">{{ $client->mode_paiement_prefere ?? 'Non spécifié' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Carte dates -->
                <div class="border rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3 border-b pb-2">
                        <i class="fas fa-calendar-alt text-blue-600 mr-2"></i>Dates
                    </h3>
                    <div class="space-y-2 text-sm">
                        <div>
                            <label class="text-gray-500">Créé le :</label>
                            <p class="font-medium">{{ $client->created_at->format('d/m/Y à H:i') }}</p>
                        </div>
                        <div>
                            <label class="text-gray-500">Modifié le :</label>
                            <p class="font-medium">{{ $client->updated_at->format('d/m/Y à H:i') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Actions rapides -->
                <div class="border rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3 border-b pb-2">
                        <i class="fas fa-bolt text-blue-600 mr-2"></i>Actions rapides
                    </h3>
                    <div class="space-y-2">
                        <button onclick="copyEmail()" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded transition text-left">
                            <i class="fas fa-envelope mr-2"></i> Copier l'email
                        </button>
                        <button onclick="copyPhone()" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded transition text-left">
                            <i class="fas fa-phone mr-2"></i> Copier le téléphone
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function copyEmail() {
    var email = '{{ $client->email }}';
    navigator.clipboard.writeText(email);
    Swal.fire({
        icon: 'success',
        title: 'Copié !',
        text: 'Email copié dans le presse-papier',
        timer: 1500,
        showConfirmButton: false
    });
}

function copyPhone() {
    var phone = '{{ $client->telephone }}';
    if (phone && phone !== '') {
        navigator.clipboard.writeText(phone);
        Swal.fire({
            icon: 'success',
            title: 'Copié !',
            text: 'Téléphone copié dans le presse-papier',
            timer: 1500,
            showConfirmButton: false
        });
    } else {
        Swal.fire({
            icon: 'info',
            title: 'Information',
            text: 'Aucun numéro de téléphone enregistré'
        });
    }
}
</script>
@endpush
@endsection