<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
   public function index(Request $request)
{
    $query = Client::query();
    
    // Recherche par nom ou email
    if ($request->has('search')) {
        $search = $request->search;
        $query->where('nom', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('telephone', 'like', "%{$search}%");
    }
    
    // Filtre par type
    if ($request->has('type')) {
        $query->where('type', $request->type);
    }
    
    // Filtre par pays
    if ($request->has('pays')) {
        $query->where('pays_facturation', $request->pays);
    }
    
    // Tri
    $sortField = $request->get('sort_by', 'created_at');
    $sortOrder = $request->get('sort_order', 'desc');
    $query->orderBy($sortField, $sortOrder);
    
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
            'last_page' => $clients->lastPage()
        ],
        'links' => [
            'next' => $clients->nextPageUrl(),
            'prev' => $clients->previousPageUrl()
        ]
    ], Response::HTTP_OK);
}

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:particulier,entreprise',
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'telephone' => 'required|string|max:50',
            'adresse_facturation' => 'required|string',
            'ville_facturation' => 'required|string|max:255',
            'code_postal_facturation' => 'required|string|max:20',
            'pays_facturation' => 'required|string|max:100',
            'adresse_livraison' => 'nullable|string',
            'ville_livraison' => 'nullable|string|max:255',
            'code_postal_livraison' => 'nullable|string|max:20',
            'pays_livraison' => 'nullable|string|max:100',
            'numero_ifu' => 'nullable|string|max:50',
            'numero_tva' => 'nullable|string|max:50',
            'devise' => 'sometimes|string|in:XOF,EUR,USD|max:3',
            'delai_paiement' => 'sometimes|integer|min:0|max:365',
            'mode_paiement_prefere' => 'nullable|in:especes,cheque,virement,carte'
        ]);

        $client = Client::create($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Client créé avec succès',
            'data' => $client
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $client = Client::find($id);
        
        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Client non trouvé'
            ], Response::HTTP_NOT_FOUND);
        }
        
        return response()->json([
            'success' => true,
            'data' => $client
        ], Response::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $client = Client::find($id);
        
        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Client non trouvé'
            ], Response::HTTP_NOT_FOUND);
        }
        
        $validated = $request->validate([
            'type' => 'sometimes|in:particulier,entreprise',
            'nom' => 'sometimes|string|max:255',
            'email' => ['sometimes', 'email', Rule::unique('clients')->ignore($client->id)],
            'telephone' => 'sometimes|string|max:50',
            'adresse_facturation' => 'sometimes|string',
            'ville_facturation' => 'sometimes|string|max:255',
            'code_postal_facturation' => 'sometimes|string|max:20',
            'pays_facturation' => 'sometimes|string|max:100',
            'adresse_livraison' => 'nullable|string',
            'ville_livraison' => 'nullable|string|max:255',
            'code_postal_livraison' => 'nullable|string|max:20',
            'pays_livraison' => 'nullable|string|max:100',
            'numero_ifu' => 'nullable|string|max:50',
            'numero_tva' => 'nullable|string|max:50',
            'devise' => 'sometimes|string|in:XOF,EUR,USD|max:3',
            'delai_paiement' => 'sometimes|integer|min:0|max:365',
            'mode_paiement_prefere' => 'nullable|in:especes,cheque,virement,carte'
        ]);

        $client->update($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Client mis à jour avec succès',
            'data' => $client
        ], Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $client = Client::find($id);
        
        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Client non trouvé'
            ], Response::HTTP_NOT_FOUND);
        }
        
        $client->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Client supprimé avec succès'
        ], Response::HTTP_OK);
    }

    // Dans ClientController.php

/**
 * Exporter les clients en CSV
 */
public function exportCsv()
{
    $clients = Client::all();
    
    $filename = "clients_" . date('Y-m-d') . ".csv";
    $handle = fopen('php://temp', 'w');
    
    // En-têtes CSV
    fputcsv($handle, [
        'ID', 'Type', 'Nom', 'Email', 'Téléphone', 
        'Ville facturation', 'Pays facturation', 'Devise'
    ]);
    
    // Données
    foreach ($clients as $client) {
        fputcsv($handle, [
            $client->id,
            $client->type,
            $client->nom,
            $client->email,
            $client->telephone,
            $client->ville_facturation,
            $client->pays_facturation,
            $client->devise
        ]);
    }
    
    rewind($handle);
    $csvContent = stream_get_contents($handle);
    fclose($handle);
    
    return response($csvContent, 200)
        ->header('Content-Type', 'text/csv')
        ->header('Content-Disposition', "attachment; filename=\"$filename\"");
}

/**
 * Statistiques des clients
 */
public function statistics()
{
    $stats = [
        'total_clients' => Client::count(),
        'clients_par_type' => [
            'particulier' => Client::where('type', 'particulier')->count(),
            'entreprise' => Client::where('type', 'entreprise')->count()
        ],
        'clients_par_pays' => Client::select('pays_facturation')
            ->selectRaw('count(*) as total')
            ->groupBy('pays_facturation')
            ->get(),
        'clients_par_devise' => Client::select('devise')
            ->selectRaw('count(*) as total')
            ->groupBy('devise')
            ->get(),
        'delai_paiement_moyen' => Client::avg('delai_paiement')
    ];
    
    return response()->json([
        'success' => true,
        'data' => $stats
    ]);
}

/**
 * Suppression multiple
 */
public function bulkDelete(Request $request)
{
    $request->validate([
        'ids' => 'required|array',
        'ids.*' => 'exists:clients,id'
    ]);
    
    $deleted = Client::whereIn('id', $request->ids)->delete();
    
    return response()->json([
        'success' => true,
        'message' => "{$deleted} client(s) supprimé(s) avec succès"
    ]);
}
}