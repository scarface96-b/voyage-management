<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Models\Voyage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiEndpointTest extends TestCase
{
    use RefreshDatabase;

    protected $adminToken;
    protected $driverToken;
    protected $admin;
    protected $driver;

    protected function setUp(): void
    {
        parent::setUp();

        // Create roles
        $adminRole = Role::create(['name' => 'admin']);
        $driverRole = Role::create(['name' => 'driver']);

        // Create users
        $this->admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role_id' => $adminRole->id
        ]);

        $this->driver = User::factory()->create([
            'email' => 'driver@example.com',
            'password' => bcrypt('password'),
            'role_id' => $driverRole->id
        ]);

        // Get tokens
        $response = $this->postJson('/api/auth/login', [
            'email' => 'admin@example.com',
            'password' => 'password'
        ]);
        $this->adminToken = $response->json('token');

        $response = $this->postJson('/api/auth/login', [
            'email' => 'driver@example.com',
            'password' => 'password'
        ]);
        $this->driverToken = $response->json('token');
    }

    /** @test */
    public function test_authentication_flow()
    {
        // Test login with valid credentials
        $response = $this->postJson('/api/auth/login', [
            'email' => 'admin@example.com',
            'password' => 'password'
        ]);
        $response->assertStatus(200)
                ->assertJsonStructure(['token']);

        // Test login with invalid credentials
        $response = $this->postJson('/api/auth/login', [
            'email' => 'admin@example.com',
            'password' => 'wrongpassword'
        ]);
        $response->assertStatus(422);

        // Test protected route access with token
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken
        ])->getJson('/api/user');
        $response->assertStatus(200);

        // Test protected route access without token
        $response = $this->getJson('/api/user');
        $response->assertStatus(401);
    }

    /** @test */
    public function test_voyage_creation_and_workflow()
    {
        // Admin creates voyage
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken
        ])->postJson('/api/voyages', [
            'id_facture' => 'TEST-001',
            'date_recu' => now(),
            'tracteur_matricule' => 'TR-001',
            'sr_matricule' => 'SR-001',
            'fournisseur_id' => $this->admin->id,
            'type_voyage' => 'aller',
            'depart_place_type' => 'Casablanca',
            'arrive_place_type' => 'Rabat',
            'n_cmr' => 'CMR-001',
            'montant_achat' => 1000.00,
            'montant_vente' => 1200.00,
            'echeances' => now()->addDays(30),
            'modalites_paiement' => 'virement',
            'status_doc' => 'published',
            'status_div' => false,
            'status_voyage' => 'initial',
        ]);

        $response->assertStatus(201);
        $voyageId = $response->json('data.id');

        // Admin assigns voyage to driver
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken
        ])->postJson("/api/voyages/{$voyageId}/assign", [
            'sous_traitant_id' => $this->driver->id
        ]);
        $response->assertStatus(200);

        // Driver validates attribution
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->driverToken
        ])->patchJson("/api/voyages/{$voyageId}/validate-attribution");
        $response->assertStatus(200);

        // Driver validates decrochage
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->driverToken
        ])->patchJson("/api/voyages/{$voyageId}/validate-decrochage");
        $response->assertStatus(200);

        // Admin validates CMR1
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken
        ])->patchJson("/api/voyages/{$voyageId}/validate-cmr", [
            'type' => 'cmr1'
        ]);
        $response->assertStatus(200);

        // Admin validates CMR2
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken
        ])->patchJson("/api/voyages/{$voyageId}/validate-cmr", [
            'type' => 'cmr2'
        ]);
        $response->assertStatus(200);

        // Verify voyage is complete
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken
        ])->getJson("/api/voyages/{$voyageId}");
        
        $response->assertStatus(200)
                ->assertJson([
                    'data' => [
                        'status' => Voyage::STATUS_COMPLET,
                        'reception_cmr1_valide' => true,
                        'reception_cmr2_valide' => true
                    ]
                ]);
    }

    /** @test */
    public function test_role_based_access()
    {
        // Create a voyage
        $voyage = Voyage::factory()->create([
            'fournisseur_id' => $this->admin->id
        ]);

        // Driver cannot access other voyages
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->driverToken
        ])->getJson("/api/voyages/{$voyage->id}");
        $response->assertStatus(403);

        // Driver cannot create voyages
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->driverToken
        ])->postJson('/api/voyages', [
            'id_facture' => 'TEST-002'
        ]);
        $response->assertStatus(403);

        // Admin can access all voyages
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken
        ])->getJson("/api/voyages/{$voyage->id}");
        $response->assertStatus(200);

        // Admin can see statistics
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken
        ])->getJson('/api/voyages/statistics');
        $response->assertStatus(200);

        // Driver cannot see statistics
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->driverToken
        ])->getJson('/api/voyages/statistics');
        $response->assertStatus(403);
    }

    /** @test */
    public function test_dashboard_data()
    {
        $response = $this->getJson('/api/dashboard');
        
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'message',
                    'statistics' => [
                        'total_roles',
                        'total_users',
                        'total_voyages',
                        'admin_users',
                        'driver_users'
                    ],
                    'api_endpoints',
                    'default_credentials'
                ]);
    }
}
