<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ClientApiTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_can_get_all_clients()
    {
        Client::factory()->count(3)->create();
        
        $response = $this->getJson('/api/clients');
        
        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'data' => [
                         '*' => ['id', 'nom', 'email']
                     ]
                 ]);
    }
    
    public function test_can_create_client()
    {
        $clientData = [
            'type' => 'entreprise',
            'nom' => 'Test Company',
            'email' => 'test@company.com',
            'telephone' => '123456789',
            'adresse_facturation' => '123 Test St',
            'ville_facturation' => 'Test City',
            'code_postal_facturation' => '12345',
            'pays_facturation' => 'Test Country'
        ];
        
        $response = $this->postJson('/api/clients', $clientData);
        
        $response->assertStatus(201)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Client créé avec succès'
                 ]);
    }
    
    public function test_can_update_client()
    {
        $client = Client::factory()->create();
        
        $response = $this->putJson("/api/clients/{$client->id}", [
            'nom' => 'Updated Name'
        ]);
        
        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'data' => ['nom' => 'Updated Name']
                 ]);
    }
    
    public function test_can_delete_client()
    {
        $client = Client::factory()->create();
        
        $response = $this->deleteJson("/api/clients/{$client->id}");
        
        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Client supprimé avec succès'
                 ]);
    }
}