<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'nom',
        'email',
        'telephone',
        'adresse_facturation',
        'ville_facturation',
        'code_postal_facturation',
        'pays_facturation',
        'adresse_livraison',
        'ville_livraison',
        'code_postal_livraison',
        'pays_livraison',
        'numero_ifu',
        'numero_tva',
        'devise',
        'delai_paiement',
        'mode_paiement_prefere',
    ];

    protected $casts = [
        'delai_paiement' => 'integer',
    ];
}
