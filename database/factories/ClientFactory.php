<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientFactory extends Factory
{
    protected $model = Client::class;

    public function definition()
    {
        return [
            'type' => $this->faker->randomElement(['particulier', 'entreprise']),
            'nom' => $this->faker->company,
            'email' => $this->faker->unique()->safeEmail,
            'telephone' => $this->faker->phoneNumber,
            'adresse_facturation' => $this->faker->streetAddress,
            'ville_facturation' => $this->faker->city,
            'code_postal_facturation' => $this->faker->postcode,
            'pays_facturation' => $this->faker->country,
            'adresse_livraison' => $this->faker->optional()->streetAddress,
            'ville_livraison' => $this->faker->optional()->city,
            'code_postal_livraison' => $this->faker->optional()->postcode,
            'pays_livraison' => $this->faker->optional()->country,
            'numero_ifu' => $this->faker->optional()->numerify('IFU-#########'),
            'numero_tva' => $this->faker->optional()->numerify('TVA-#########'),
            'devise' => $this->faker->randomElement(['XOF', 'EUR', 'USD']),
            'delai_paiement' => $this->faker->numberBetween(0, 365),
            'mode_paiement_prefere' => $this->faker->optional()->randomElement(['especes', 'cheque', 'virement', 'carte'])
        ];
    }
}