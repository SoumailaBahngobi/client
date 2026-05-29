<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    
/*public function index()
    {
        $clients = Client::paginate(10);
        return view('clients.index', compact('clients'));
    }*/

    public function index(Request $request)
{
    $query = Client::query();
    
    if ($request->has('search')) {
        $search = $request->search;
        $query->where('nom', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('telephone', 'like', "%{$search}%");
    }
    
    $clients = $query->paginate(10);
    return view('clients.index', compact('clients'));
}

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        return view('clients.create');
    }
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
            'devise' => 'nullable|string|in:XOF,EUR,USD',
            'delai_paiement' => 'nullable|integer|min:0|max:365',
            'mode_paiement_prefere' => 'nullable|string|in:especes,cheque,virement,carte'
        ]);

        Client::create($validated);

        return redirect()->route('clients.index')
                         ->with('success', 'Client créé avec succès!');
    }

    /**
     * Afficher les détails d'un client
     */
    public function show(Client $client)
    {
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'type' => 'required|in:particulier,entreprise',
            'nom' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('clients')->ignore($client->id)],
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
            'devise' => 'nullable|string|in:XOF,EUR,USD',
            'delai_paiement' => 'nullable|integer|min:0|max:365',
            'mode_paiement_prefere' => 'nullable|string|in:especes,cheque,virement,carte'
        ]);

        $client->update($validated);

        return redirect()->route('clients.index')
                         ->with('success', 'Client mis à jour avec succès!');
    }


    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route('clients.index')
                         ->with('success', 'Client supprimé avec succès!');
    }

}
