<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'nom' => $this->nom,
            'email' => $this->email,
            'telephone' => $this->telephone,
            'adresse_facturation' => $this->adresse_facturation,
            'ville_facturation' => $this->ville_facturation,
            'code_postal_facturation' => $this->code_postal_facturation,
            'pays_facturation' => $this->pays_facturation,
            'adresse_livraison' => $this->adresse_livraison,
            'ville_livraison' => $this->ville_livraison,
            'code_postal_livraison' => $this->code_postal_livraison,
            'pays_livraison' => $this->pays_livraison,
            'numero_ifu' => $this->numero_ifu,
            'numero_tva' => $this->numero_tva,
            'devise' => $this->devise,
            'delai_paiement' => $this->delai_paiement,
            'mode_paiement_prefere' => $this->mode_paiement_prefere,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}