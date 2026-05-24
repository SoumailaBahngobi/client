<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory, SoftDeletes;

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
        'deleted_at' => 'datetime',
    ];

    protected $attributes = [
        'devise' => 'XOF', // Valeur par défaut pour la devise
        'delai_paiement' => 30, // Délai de paiement par défaut
    ];

    // Accesseurs
    public function getNomCompletAttribute(): string
    {
        return $this->nom;
    }

    // Mutateur pour mettre en forme le nom
    public function setNomAttribute($value): void
    {
        $this->attributes['nom'] = ucwords(strtolower($value));
    }

    // Mutateur pour mettre en forme l'email
    public function setEmailAttribute($value): void
    {
        $this->attributes['email'] = strtolower($value);
    }

    // Scope pour filtrer par type
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Scope pour la recherche
    public function scopeSearch($query, $search)
    {
        return $query->where('nom', 'like', "%{$search}%")
                     ->orWhere('email', 'like', "%{$search}%")
                     ->orWhere('numero_ifu', 'like', "%{$search}%")
                     ->orWhere('telephone', 'like', "%{$search}%");
    }

    // Scope pour les clients actifs (non supprimés)
    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }

    // Scope pour les entreprises uniquement
    public function scopeEntreprises($query)
    {
        return $query->where('type', 'entreprise');
    }

    // Scope pour les particuliers uniquement
    public function scopeParticuliers($query)
    {
        return $query->where('type', 'particulier');
    }

    // Vérifier si c'est une entreprise
    public function isEntreprise(): bool
    {
        return $this->type === 'entreprise';
    }

    // Vérifier si c'est un particulier
    public function isParticulier(): bool
    {
        return $this->type === 'particulier';
    }

    // Obtenir l'adresse complète de facturation
    public function getAdresseFacturationCompleteAttribute(): string
    {
        $adresse = $this->adresse_facturation;
        if ($this->code_postal_facturation) {
            $adresse .= ", {$this->code_postal_facturation}";
        }
        $adresse .= ", {$this->ville_facturation}, {$this->pays_facturation}";
        return $adresse;
    }

    // Obtenir l'adresse complète de livraison
    public function getAdresseLivraisonCompleteAttribute(): string
    {
        if (!$this->adresse_livraison) {
            return $this->adresse_facturation_complete;
        }
        
        $adresse = $this->adresse_livraison;
        if ($this->code_postal_livraison) {
            $adresse .= ", {$this->code_postal_livraison}";
        }
        $adresse .= ", {$this->ville_livraison}, {$this->pays_livraison}";
        return $adresse;
    }

    // Relation avec les factures (à créer plus tard)
    // public function factures()
    // {
    //     return $this->hasMany(Facture::class);
    // }

    // Boot method pour les événements du modèle
    protected static function boot()
    {
        parent::boot();

        // Événement avant création
        static::creating(function ($client) {
            if (empty($client->devise)) {
                $client->devise = 'XOF';
            }
            if (empty($client->delai_paiement)) {
                $client->delai_paiement = 30;
            }
        });
    }
}