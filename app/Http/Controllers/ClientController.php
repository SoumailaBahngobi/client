<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ClientController extends Controller
{
    /**
     * Afficher la liste des clients
     */
    public function index(Request $request): JsonResponse
    {
        $query = Client::query();

        // Filtre par type
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Recherche
        if ($request->has('search')) {
            $query->search($request->search);
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $clients = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $clients->items(),
            'meta' => [
                'current_page' => $clients->currentPage(),
                'per_page' => $clients->perPage(),
                'total' => $clients->total(),
                'last_page' => $clients->lastPage(),
            ]
        ]);
    }

    /**
     * Créer un nouveau client
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|string|in:particulier,entreprise',
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'telephone' => 'nullable|string|max:20',
            'adresse_facturation' => 'required|string|max:255',
            'ville_facturation' => 'required|string|max:100',
            'code_postal_facturation' => 'nullable|string|max:20',
            'pays_facturation' => 'required|string|max:100',
            'adresse_livraison' => 'nullable|string|max:255',
            'ville_livraison' => 'nullable|string|max:100',
            'code_postal_livraison' => 'nullable|string|max:20',
            'pays_livraison' => 'nullable|string|max:100',
            'numero_ifu' => 'required_if:type,entreprise|nullable|string|max:50',
            'numero_tva' => 'nullable|string|max:50',
            'devise' => 'nullable|string|size:3',
            'delai_paiement' => 'nullable|integer|min:0',
            'mode_paiement_prefere' => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        // Si adresse livraison non fournie, utiliser adresse facturation
        $data = $validator->validated();
        if (empty($data['adresse_livraison'])) {
            $data['adresse_livraison'] = $data['adresse_facturation'];
            $data['ville_livraison'] = $data['ville_facturation'];
            $data['code_postal_livraison'] = $data['code_postal_facturation'] ?? null;
            $data['pays_livraison'] = $data['pays_facturation'];
        }

        $client = Client::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Client créé avec succès',
            'data' => $client
        ], 201);
    }

    /**
     * Afficher un client spécifique
     */
    public function show($id): JsonResponse
    {
        $client = Client::find($id);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Client non trouvé'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $client
        ]);
    }

    /**
     * Mettre à jour un client
     */
    public function update(Request $request, $id): JsonResponse
    {
        $client = Client::find($id);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Client non trouvé'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'type' => 'sometimes|string|in:particulier,entreprise',
            'nom' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:clients,email,' . $id,
            'telephone' => 'nullable|string|max:20',
            'adresse_facturation' => 'sometimes|string|max:255',
            'ville_facturation' => 'sometimes|string|max:100',
            'code_postal_facturation' => 'nullable|string|max:20',
            'pays_facturation' => 'sometimes|string|max:100',
            'adresse_livraison' => 'nullable|string|max:255',
            'ville_livraison' => 'nullable|string|max:100',
            'code_postal_livraison' => 'nullable|string|max:20',
            'pays_livraison' => 'nullable|string|max:100',
            'numero_ifu' => 'nullable|string|max:50',
            'numero_tva' => 'nullable|string|max:50',
            'devise' => 'nullable|string|size:3',
            'delai_paiement' => 'nullable|integer|min:0',
            'mode_paiement_prefere' => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        $client->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Client mis à jour avec succès',
            'data' => $client
        ]);
    }

    /**
     * Supprimer un client (soft delete)
     */
    public function destroy($id): JsonResponse
    {
        $client = Client::find($id);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Client non trouvé'
            ], 404);
        }

        // Vérifier si le client a des factures avant suppression (optionnel)
        // if ($client->factures()->exists()) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Impossible de supprimer un client qui a des factures'
        //     ], 409);
        // }

        $client->delete();

        return response()->json([
            'success' => true,
            'message' => 'Client supprimé avec succès'
        ]);
    }

    /**
     * Restaurer un client supprimé
     */
    public function restore($id): JsonResponse
    {
        $client = Client::withTrashed()->find($id);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Client non trouvé'
            ], 404);
        }

        $client->restore();

        return response()->json([
            'success' => true,
            'message' => 'Client restauré avec succès',
            'data' => $client
        ]);
    }

    /**
     * Supprimer définitivement un client
     */
    public function forceDelete($id): JsonResponse
    {
        $client = Client::withTrashed()->find($id);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Client non trouvé'
            ], 404);
        }

        $client->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Client supprimé définitivement'
        ]);
    }

    /**
     * Rechercher des clients
     */
    public function search($term): JsonResponse
    {
        if (empty($term)) {
            return response()->json([
                'success' => false,
                'message' => 'Terme de recherche requis'
            ], 400);
        }

        $clients = Client::where('nom', 'LIKE', "%{$term}%")
                     ->orWhere('email', 'LIKE', "%{$term}%")
                     ->orWhere('telephone', 'LIKE', "%{$term}%")
                     ->orWhere('numero_ifu', 'LIKE', "%{$term}%")
                     ->paginate(15);
    
        return response()->json([
            'success' => true,
            'data' => $clients->items(),
            'meta' => [
                'total' => $clients->total(),
                'current_page' => $clients->currentPage(),
                'per_page' => $clients->perPage(),
                'last_page' => $clients->lastPage(),
                'search_term' => $term
            ]
        ]);
    }

    /**
     * Filtrer les clients par type
     */
    public function getByType($type): JsonResponse
    {
        if (!in_array($type, ['particulier', 'entreprise'])) {
            return response()->json([
                'success' => false,
                'message' => 'Type invalide. Types acceptés: particulier, entreprise'
            ], 400);
        }

        $clients = Client::where('type', $type)->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $clients->items(),
            'meta' => [
                'total' => $clients->total(),
                'current_page' => $clients->currentPage(),
                'per_page' => $clients->perPage(),
                'last_page' => $clients->lastPage(),
                'type' => $type
            ]
        ]);
    }

    /**
     * Statistiques des clients
     */
    public function stats(): JsonResponse
    {
        $total = Client::count();
        $entreprises = Client::where('type', 'entreprise')->count();
        $particuliers = Client::where('type', 'particulier')->count();
        $supprimes = Client::onlyTrashed()->count();
        
        $dernierAjout = Client::latest()->first();
        $derniereModification = Client::latest('updated_at')->first();
        
        // Statistiques par devise
        $devises = Client::whereNotNull('devise')
                        ->select('devise')
                        ->selectRaw('count(*) as total')
                        ->groupBy('devise')
                        ->get();

        // Top 5 des clients avec le plus grand nombre de factures (si relation existe)
        // $topClients = Client::withCount('factures')->orderBy('factures_count', 'desc')->limit(5)->get();

        return response()->json([
            'success' => true,
            'data' => [
                'total_clients' => $total,
                'entreprises' => $entreprises,
                'particuliers' => $particuliers,
                'clients_supprimes' => $supprimes,
                'pourcentage_entreprises' => $total > 0 ? round(($entreprises / $total) * 100, 2) : 0,
                'pourcentage_particuliers' => $total > 0 ? round(($particuliers / $total) * 100, 2) : 0,
                'dernier_ajout' => $dernierAjout ? [
                    'id' => $dernierAjout->id,
                    'nom' => $dernierAjout->nom,
                    'email' => $dernierAjout->email,
                    'type' => $dernierAjout->type,
                    'created_at' => $dernierAjout->created_at
                ] : null,
                'derniere_modification' => $derniereModification ? [
                    'id' => $derniereModification->id,
                    'nom' => $derniereModification->nom,
                    'email' => $derniereModification->email,
                    'updated_at' => $derniereModification->updated_at
                ] : null,
                'statistiques_devises' => $devises,
                // 'top_clients' => $topClients ?? []
            ]
        ]);
    }

    /**
     * Exporter les clients en CSV
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $query = Client::query();

        // Appliquer les filtres si nécessaire
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('search')) {
            $query->search($request->search);
        }

        $clients = $query->get();
        
        if ($clients->isEmpty()) {
            // Rediriger ou retourner une réponse d'erreur
            abort(404, 'Aucun client à exporter');
        }
        
        $csvFileName = 'clients_' . date('Y-m-d_His') . '.csv';
        
        $callback = function() use ($clients) {
            $file = fopen('php://output', 'w');
            // Ajout du BOM pour UTF-8 (gère les accents)
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // En-têtes CSV
            fputcsv($file, [
                'ID', 'Type', 'Nom', 'Email', 'Téléphone',
                'Adresse Facturation', 'Ville Facturation', 'Code Postal', 'Pays Facturation',
                'Adresse Livraison', 'Ville Livraison', 'Code Postal', 'Pays Livraison',
                'IFU', 'TVA', 'Devise', 'Délai Paiement (jours)', 'Mode Paiement Préféré', 
                'Date Création', 'Date Modification'
            ], ';');
            
            // Données
            foreach ($clients as $client) {
                fputcsv($file, [
                    $client->id,
                    $client->type === 'particulier' ? 'Particulier' : 'Entreprise',
                    $client->nom,
                    $client->email,
                    $client->telephone,
                    $client->adresse_facturation,
                    $client->ville_facturation,
                    $client->code_postal_facturation,
                    $client->pays_facturation,
                    $client->adresse_livraison,
                    $client->ville_livraison,
                    $client->code_postal_livraison,
                    $client->pays_livraison,
                    $client->numero_ifu,
                    $client->numero_tva,
                    $client->devise,
                    $client->delai_paiement,
                    $client->mode_paiement_prefere,
                    $client->created_at,
                    $client->updated_at
                ], ';');
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $csvFileName . '"',
            'Cache-Control' => 'private, max-age=0, must-revalidate'
        ]);
    }

    /**
     * Exporter les clients en JSON
     */
    public function exportJson(Request $request): JsonResponse
    {
        $query = Client::query();

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('search')) {
            $query->search($request->search);
        }

        $clients = $query->get();

        return response()->json([
            'success' => true,
            'total' => $clients->count(),
            'data' => $clients,
            'exported_at' => now()->toDateTimeString(),
            'filters' => $request->only(['type', 'search'])
        ]);
    }

    /**
     * Afficher les clients supprimés (soft delete)
     */
    public function trashed(): JsonResponse
    {
        $clients = Client::onlyTrashed()->paginate(15);
        
        return response()->json([
            'success' => true,
            'data' => $clients->items(),
            'meta' => [
                'total' => $clients->total(),
                'current_page' => $clients->currentPage(),
                'per_page' => $clients->perPage(),
                'last_page' => $clients->lastPage(),
            ]
        ]);
    }

    /**
     * Obtenir les clients récemment créés
     */
    public function recent(Request $request): JsonResponse
    {
        $limit = $request->get('limit', 10);
        
        $clients = Client::latest()
                        ->limit($limit)
                        ->get();
        
        return response()->json([
            'success' => true,
            'data' => $clients,
            'meta' => [
                'limit' => $limit,
                'total_returned' => $clients->count()
            ]
        ]);
    }

    /**
     * Mise à jour批量 (Bulk update)
     */
    public function bulkUpdate(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array',
            'ids.*' => 'exists:clients,id',
            'data' => 'required|array',
            'data.delai_paiement' => 'nullable|integer|min:0',
            'data.devise' => 'nullable|string|size:3',
            'data.mode_paiement_prefere' => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        $updatedCount = Client::whereIn('id', $request->ids)
                              ->update($request->data);

        return response()->json([
            'success' => true,
            'message' => "{$updatedCount} client(s) mis à jour avec succès",
            'updated_count' => $updatedCount
        ]);
    }

     public function webIndex(): \Illuminate\View\View
    {
        return view('clients.index');
    }
    
    /**
     * Afficher le formulaire de création (WEB)
     */
    public function webCreate(): \Illuminate\View\View
    {
        return view('clients.create');
    }
    
    /**
     * Afficher les détails d'un client (WEB)
     */
    public function webShow($id): \Illuminate\View\View
    {
        $client = Client::findOrFail($id);
        return view('clients.show', compact('client'));
    }
    
    /**
     * Afficher le formulaire d'édition (WEB)
     */
    public function webEdit($id): \Illuminate\View\View
    {
        $client = Client::findOrFail($id);
        return view('clients.edit', compact('client'));
    }
    
    /**
     * Afficher les statistiques (WEB)
     */
    public function webStats(): \Illuminate\View\View
    {
        return view('clients.stats');
    }
    
    /**
     * Créer un client (WEB - formulaire)
     */
    public function webStore(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|string|in:particulier,entreprise',
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'telephone' => 'nullable|string|max:20',
            'adresse_facturation' => 'required|string|max:255',
            'ville_facturation' => 'required|string|max:100',
            'code_postal_facturation' => 'nullable|string|max:20',
            'pays_facturation' => 'required|string|max:100',
            'adresse_livraison' => 'nullable|string|max:255',
            'ville_livraison' => 'nullable|string|max:100',
            'code_postal_livraison' => 'nullable|string|max:20',
            'pays_livraison' => 'nullable|string|max:100',
            'numero_ifu' => 'required_if:type,entreprise|nullable|string|max:50',
            'numero_tva' => 'nullable|string|max:50',
            'devise' => 'nullable|string|size:3',
            'delai_paiement' => 'nullable|integer|min:0',
            'mode_paiement_prefere' => 'nullable|string|max:50',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        $data = $validator->validated();
        if (empty($data['adresse_livraison'])) {
            $data['adresse_livraison'] = $data['adresse_facturation'];
            $data['ville_livraison'] = $data['ville_facturation'];
            $data['code_postal_livraison'] = $data['code_postal_facturation'] ?? null;
            $data['pays_livraison'] = $data['pays_facturation'];
        }
        
        $client = Client::create($data);
        
        return redirect()->route('clients.show', $client->id)
            ->with('success', 'Client créé avec succès');
    }
    
    /**
     * Mettre à jour un client (WEB - formulaire)
     */
    public function webUpdate(Request $request, $id): \Illuminate\Http\RedirectResponse
    {
        $client = Client::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'type' => 'sometimes|string|in:particulier,entreprise',
            'nom' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:clients,email,' . $id,
            'telephone' => 'nullable|string|max:20',
            'adresse_facturation' => 'sometimes|string|max:255',
            'ville_facturation' => 'sometimes|string|max:100',
            'code_postal_facturation' => 'nullable|string|max:20',
            'pays_facturation' => 'sometimes|string|max:100',
            'adresse_livraison' => 'nullable|string|max:255',
            'ville_livraison' => 'nullable|string|max:100',
            'code_postal_livraison' => 'nullable|string|max:20',
            'pays_livraison' => 'nullable|string|max:100',
            'numero_ifu' => 'nullable|string|max:50',
            'numero_tva' => 'nullable|string|max:50',
            'devise' => 'nullable|string|size:3',
            'delai_paiement' => 'nullable|integer|min:0',
            'mode_paiement_prefere' => 'nullable|string|max:50',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        $client->update($validator->validated());
        
        return redirect()->route('clients.show', $client->id)
            ->with('success', 'Client mis à jour avec succès');
    }
    
    /**
     * Supprimer un client (WEB)
     */
    public function webDestroy($id): \Illuminate\Http\RedirectResponse
    {
        $client = Client::findOrFail($id);
        $client->delete();
        
        return redirect()->route('clients.index')
            ->with('success', 'Client supprimé avec succès');
    }
}