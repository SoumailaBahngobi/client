<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ClientApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test de récupération de tous les clients
     */
    public function test_can_get_all_clients()
    {
        Client::factory()->count(3)->create();

        $response = $this->getJson('/api/clients');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'data' => [
                         '*' => ['id', 'nom', 'email', 'type', 'telephone']
                     ]
                 ]);
    }

    /**
     * Test de création d'un client
     */
    public function test_can_create_client()
    {
        $clientData = [
            'type' => 'entreprise',
            'nom' => 'Société Test',
            'email' => 'test@example.com',
            'telephone' => '123456789',
            'adresse_facturation' => '123 Rue Test',
            'ville_facturation' => 'Cotonou',
            'code_postal_facturation' => '01BP1234',
            'pays_facturation' => 'Bénin',
            'devise' => 'XOF',
            'delai_paiement' => 30
        ];

        $response = $this->postJson('/api/clients', $clientData);

        $response->assertStatus(201)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Client créé avec succès'
                 ])
                 ->assertJsonStructure([
                     'success',
                     'message',
                     'data' => ['id', 'nom', 'email']
                 ]);

        $this->assertDatabaseHas('clients', ['email' => 'test@example.com']);
    }

    /**
     * Test validation de création
     */
    public function test_validation_fails_when_creating_client()
    {
        $response = $this->postJson('/api/clients', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['type', 'nom', 'email']);
    }

    /**
     * Test d'affichage d'un client spécifique
     */
    public function test_can_show_single_client()
    {
        $client = Client::factory()->create();

        $response = $this->getJson("/api/clients/{$client->id}");

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'data' => [
                         'id' => $client->id,
                         'nom' => $client->nom,
                         'email' => $client->email
                     ]
                 ]);
    }

    /**
     * Test mise à jour d'un client
     */
    public function test_can_update_client()
    {
        $client = Client::factory()->create();
        
        $updatedData = [
            'nom' => 'Nouveau Nom Modifié',
            'telephone' => '987654321'
        ];

        $response = $this->putJson("/api/clients/{$client->id}", $updatedData);

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Client mis à jour avec succès'
                 ]);

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'nom' => 'Nouveau Nom Modifié'
        ]);
    }

    /**
     * Test suppression d'un client
     */
    public function test_can_delete_client()
    {
        $client = Client::factory()->create();

        $response = $this->deleteJson("/api/clients/{$client->id}");

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Client supprimé avec succès'
                 ]);

        $this->assertDatabaseMissing('clients', ['id' => $client->id]);
    }

    /**
     * Test email unique
     */
    public function test_email_must_be_unique()
    {
        $existingClient = Client::factory()->create(['email' => 'existant@test.com']);

        $response = $this->postJson('/api/clients', [
            'type' => 'particulier',
            'nom' => 'Test',
            'email' => 'existant@test.com',
            'telephone' => '123456789',
            'adresse_facturation' => 'Test',
            'ville_facturation' => 'Cotonou',
            'code_postal_facturation' => '12345',
            'pays_facturation' => 'Bénin'
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['email']);
    }

    /**
     * Test client non trouvé
     */
    public function test_returns_404_when_client_not_found()
    {
        $response = $this->getJson('/api/clients/99999');

        $response->assertStatus(404)
                 ->assertJson([
                     'success' => false,
                     'message' => 'Client non trouvé'
                 ]);
    }
}