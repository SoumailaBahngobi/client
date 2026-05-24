{{-- resources/views/clients/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Liste des Clients')

@section('content')
<div x-data="clientsManager()" x-init="init()" x-cloak>
    <!-- En-tête -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-users text-blue-600 mr-2"></i>
            Gestion des Clients
        </h1>
        <div class="flex space-x-3">
            <a href="{{ route('clients.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                <i class="fas fa-plus mr-2"></i> Nouveau Client
            </a>
            <button @click="exportCSV()" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                <i class="fas fa-download mr-2"></i> Export CSV
            </button>
        </div>
    </div>

    <!-- Filtres et recherche -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    <input type="text" 
                           x-model="searchTerm" 
                           @keyup.enter="search()"
                           placeholder="Nom, email, téléphone..."
                           class="pl-10 w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Type de client</label>
                <select x-model="typeFilter" @change="filter()" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Tous</option>
                    <option value="particulier">Particulier</option>
                    <option value="entreprise">Entreprise</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Afficher</label>
                <select x-model="perPage" @change="filter()" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="15">15 par page</option>
                    <option value="25">25 par page</option>
                    <option value="50">50 par page</option>
                    <option value="100">100 par page</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Chargement -->
    <div x-show="loading" class="text-center py-8">
        <i class="fas fa-spinner fa-spin text-4xl text-blue-600"></i>
        <p class="mt-2 text-gray-600">Chargement...</p>
    </div>

    <!-- Tableau des clients -->
    <div x-show="!loading" class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ville</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IFU/TVA</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <template x-for="client in clients" :key="client.id">
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" x-text="client.id"></td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900" x-text="client.nom"></div>
                                <div class="text-xs text-gray-500" x-text="client.type === 'entreprise' ? 'Entreprise' : 'Particulier'"></div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900" x-text="client.email"></div>
                                <div class="text-xs text-gray-500" x-text="client.telephone || 'Pas de téléphone'"></div>
                            </td>
                            <td class="px-6 py-4">
                                <span x-show="client.type === 'entreprise'" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    Entreprise
                                </span>
                                <span x-show="client.type === 'particulier'" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Particulier
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" x-text="client.ville_facturation || '-'"></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div x-text="client.numero_ifu || '-'"></div>
                                <div class="text-xs" x-text="client.numero_tva ? 'TVA: ' + client.numero_tva : ''"></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a :href="`/clients/${client.id}`" class="text-blue-600 hover:text-blue-900 mr-3" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a :href="`/clients/${client.id}/edit`" class="text-yellow-600 hover:text-yellow-900 mr-3" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button @click="deleteClient(client.id)" class="text-red-600 hover:text-red-900" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="bg-gray-50 px-6 py-3 flex items-center justify-between border-t border-gray-200">
            <div class="flex-1 flex justify-between sm:hidden">
                <button @click="prevPage" :disabled="currentPage === 1" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Précédent
                </button>
                <button @click="nextPage" :disabled="currentPage === lastPage" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Suivant
                </button>
            </div>
            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-gray-700">
                        Affichage de <span class="font-medium" x-text="from"></span> à <span class="font-medium" x-text="to"></span> sur <span class="font-medium" x-text="total"></span> clients
                    </p>
                </div>
                <div>
                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                        <button @click="firstPage" :disabled="currentPage === 1" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <i class="fas fa-angle-double-left"></i>
                        </button>
                        <button @click="prevPage" :disabled="currentPage === 1" class="relative inline-flex items-center px-2 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <i class="fas fa-angle-left"></i>
                        </button>
                        <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-blue-50 text-sm font-medium text-blue-600">
                            <span x-text="currentPage"></span> / <span x-text="lastPage"></span>
                        </span>
                        <button @click="nextPage" :disabled="currentPage === lastPage" class="relative inline-flex items-center px-2 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <i class="fas fa-angle-right"></i>
                        </button>
                        <button @click="lastPage" :disabled="currentPage === lastPage" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <i class="fas fa-angle-double-right"></i>
                        </button>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function clientsManager() {
        return {
            clients: [],
            loading: true,
            searchTerm: '',
            typeFilter: '',
            perPage: 15,
            currentPage: 1,
            lastPage: 1,
            total: 0,
            from: 0,
            to: 0,
            
            init() {
                this.fetchClients();
            },
            
            fetchClients() {
                this.loading = true;
                let url = `/api/v1/clients?page=${this.currentPage}&per_page=${this.perPage}`;
                if (this.searchTerm) url += `&search=${this.searchTerm}`;
                if (this.typeFilter) url += `&type=${this.typeFilter}`;
                
                fetch(url, {
                    headers: {
                        'Authorization': 'Bearer ' + localStorage.getItem('token'),
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    this.clients = data.data;
                    this.currentPage = data.meta.current_page;
                    this.lastPage = data.meta.last_page;
                    this.total = data.meta.total;
                    this.from = (this.currentPage - 1) * this.perPage + 1;
                    this.to = Math.min(this.currentPage * this.perPage, this.total);
                    this.loading = false;
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    this.loading = false;
                    Swal.fire('Erreur', 'Impossible de charger les clients', 'error');
                });
            },
            
            search() {
                this.currentPage = 1;
                this.fetchClients();
            },
            
            filter() {
                this.currentPage = 1;
                this.fetchClients();
            },
            
            prevPage() {
                if (this.currentPage > 1) {
                    this.currentPage--;
                    this.fetchClients();
                }
            },
            
            nextPage() {
                if (this.currentPage < this.lastPage) {
                    this.currentPage++;
                    this.fetchClients();
                }
            },
            
            firstPage() {
                this.currentPage = 1;
                this.fetchClients();
            },
            
            lastPage() {
                this.currentPage = this.lastPage;
                this.fetchClients();
            },
            
            deleteClient(id) {
                Swal.fire({
                    title: 'Confirmation',
                    text: 'Êtes-vous sûr de vouloir supprimer ce client ?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Oui, supprimer',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`/api/v1/clients/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'Authorization': 'Bearer ' + localStorage.getItem('token'),
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire('Supprimé!', 'Client supprimé avec succès', 'success');
                                this.fetchClients();
                            } else {
                                Swal.fire('Erreur!', data.message, 'error');
                            }
                        });
                    }
                });
            },
            
            exportCSV() {
                let url = `/api/v1/clients/export/csv`;
                if (this.searchTerm) url += `?search=${this.searchTerm}`;
                if (this.typeFilter) url += `&type=${this.typeFilter}`;
                
                window.open(url, '_blank');
            }
        }
    }
</script>
@endpush
@endsection