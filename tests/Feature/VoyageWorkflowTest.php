<?php

namespace Tests\Feature;

use App\Models\Attachment;
use App\Models\Role;
use App\Models\User;
use App\Models\Voyage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class VoyageWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $driver;
    protected Voyage $voyage;

    protected function setUp(): void
    {
        parent::setUp();

        // Create roles
        $adminRole = Role::create(['name' => 'admin']);
        $driverRole = Role::create(['name' => 'driver']);

        // Create users
        $this->admin = User::factory()->create(['role_id' => $adminRole->id]);
        $this->driver = User::factory()->create(['role_id' => $driverRole->id]);

        // Create a test voyage
        $this->voyage = Voyage::factory()->create([
            'fournisseur_id' => $this->admin->id,
            'status' => Voyage::STATUS_INITIAL,
        ]);

        Storage::fake('s3');
    }

    public function test_admin_can_create_voyage(): void
    {
        Sanctum::actingAs($this->admin);

        $voyageData = [
            'id_facture' => 'FAC-2024-001',
            'date_recu' => now()->format('Y-m-d H:i:s'),
            'tracteur_matricule' => 'TR-001',
            'sr_matricule' => 'SR-001',
            'fournisseur_id' => $this->admin->id,
            'type_voyage' => 'aller',
            'depart_place_type' => 'Casablanca',
            'arrive_place_type' => 'Rabat',
            'n_cmr' => 'CMR-001',
            'montant_achat' => 1000.00,
            'montant_vente' => 1200.00,
            'echeances' => now()->addDays(30)->format('Y-m-d'),
            'modalites_paiement' => 'virement',
        ];

        $response = $this->postJson('/api/voyages', $voyageData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'message',
                    'data' => [
                        'id',
                        'id_facture',
                        'status',
                    ]
                ]);

        $this->assertDatabaseHas('voyages', [
            'id_facture' => 'FAC-2024-001',
            'status' => Voyage::STATUS_INITIAL,
        ]);
    }

    public function test_admin_can_assign_voyage_to_driver(): void
    {
        Sanctum::actingAs($this->admin);

        $file = UploadedFile::fake()->create('attribution.pdf', 100, 'application/pdf');

        $response = $this->putJson("/api/voyages/{$this->voyage->id}/assign", [
            'sous_traitant_id' => $this->driver->id,
            'attachments' => [$file],
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Voyage attribué avec succès',
                ]);

        $this->voyage->refresh();
        $this->assertEquals(Voyage::STATUS_ATTRIBUE, $this->voyage->status);
        $this->assertEquals($this->driver->id, $this->voyage->sous_traitant_id);

        // Check attachment was created
        $this->assertDatabaseHas('attachments', [
            'voyage_id' => $this->voyage->id,
            'type' => Attachment::TYPE_ATTRIBUTION,
            'user_id' => $this->admin->id,
        ]);
    }

    public function test_driver_can_validate_attribution(): void
    {
        // First assign the voyage
        $this->voyage->update([
            'sous_traitant_id' => $this->driver->id,
            'status' => Voyage::STATUS_ATTRIBUE,
        ]);

        Sanctum::actingAs($this->driver);

        $response = $this->patchJson("/api/voyages/{$this->voyage->id}/validate-attribution");

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Attribution validée avec succès',
                ]);

        $this->voyage->refresh();
        $this->assertEquals(Voyage::STATUS_RECU_ATTRIBUTION, $this->voyage->status);
    }

    public function test_driver_can_validate_decrochage(): void
    {
        // Set voyage to correct status
        $this->voyage->update([
            'sous_traitant_id' => $this->driver->id,
            'status' => Voyage::STATUS_RECU_ATTRIBUTION,
        ]);

        Sanctum::actingAs($this->driver);

        $file = UploadedFile::fake()->create('decrochage.pdf', 100, 'application/pdf');

        $response = $this->patchJson("/api/voyages/{$this->voyage->id}/validate-decrochage", [
            'attachments' => [$file],
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Décrochage validé avec succès',
                ]);

        $this->voyage->refresh();
        $this->assertEquals(Voyage::STATUS_DECROCHAGE, $this->voyage->status);
    }

    public function test_parallel_cmr_validation_workflow(): void
    {
        // Set voyage to correct status
        $this->voyage->update([
            'sous_traitant_id' => $this->driver->id,
            'status' => Voyage::STATUS_DECROCHAGE,
        ]);

        Sanctum::actingAs($this->admin);

        // Validate CMR1
        $response1 = $this->patchJson("/api/voyages/{$this->voyage->id}/validate-cmr", [
            'type' => 'cmr1',
        ]);

        $response1->assertStatus(200);
        $this->voyage->refresh();
        $this->assertTrue($this->voyage->reception_cmr1_valide);
        $this->assertFalse($this->voyage->reception_cmr2_valide);
        $this->assertEquals(Voyage::STATUS_DECROCHAGE, $this->voyage->status);

        // Validate CMR2
        $response2 = $this->patchJson("/api/voyages/{$this->voyage->id}/validate-cmr", [
            'type' => 'cmr2',
        ]);

        $response2->assertStatus(200)
                 ->assertJson([
                     'message' => 'Voyage complété avec succès!',
                 ]);

        $this->voyage->refresh();
        $this->assertTrue($this->voyage->reception_cmr1_valide);
        $this->assertTrue($this->voyage->reception_cmr2_valide);
        $this->assertEquals(Voyage::STATUS_COMPLET, $this->voyage->status);
    }

    public function test_driver_cannot_access_other_voyages(): void
    {
        $otherDriver = User::factory()->create([
            'role_id' => Role::where('name', 'driver')->first()->id,
        ]);

        $this->voyage->update(['sous_traitant_id' => $otherDriver->id]);

        Sanctum::actingAs($this->driver);

        $response = $this->getJson("/api/voyages/{$this->voyage->id}");

        $response->assertStatus(403);
    }

    public function test_voyage_statistics_admin_only(): void
    {
        Sanctum::actingAs($this->driver);

        $response = $this->getJson('/api/voyages/statistics');
        $response->assertStatus(403);

        Sanctum::actingAs($this->admin);

        $response = $this->getJson('/api/voyages/statistics');
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        'total_voyages',
                        'voyages_by_status',
                        'total_revenue',
                        'total_cost',
                        'overdue_voyages',
                    ]
                ]);
    }

    public function test_voyage_list_filtering_by_role(): void
    {
        // Create voyages for different drivers
        $voyage1 = Voyage::factory()->create([
            'sous_traitant_id' => $this->driver->id,
            'status' => Voyage::STATUS_ATTRIBUE,
        ]);

        $otherDriver = User::factory()->create([
            'role_id' => Role::where('name', 'driver')->first()->id,
        ]);

        $voyage2 = Voyage::factory()->create([
            'sous_traitant_id' => $otherDriver->id,
            'status' => Voyage::STATUS_ATTRIBUE,
        ]);

        // Driver should only see their voyages
        Sanctum::actingAs($this->driver);
        $response = $this->getJson('/api/voyages');
        $response->assertStatus(200);
        
        $voyageIds = collect($response->json('data'))->pluck('id')->toArray();
        $this->assertContains($voyage1->id, $voyageIds);
        $this->assertNotContains($voyage2->id, $voyageIds);

        // Admin should see all voyages
        Sanctum::actingAs($this->admin);
        $response = $this->getJson('/api/voyages');
        $response->assertStatus(200);
        
        $voyageIds = collect($response->json('data'))->pluck('id')->toArray();
        $this->assertContains($voyage1->id, $voyageIds);
        $this->assertContains($voyage2->id, $voyageIds);
    }

    public function test_authentication_required(): void
    {
        $response = $this->getJson('/api/voyages');
        $response->assertStatus(401);

        $response = $this->postJson('/api/voyages', []);
        $response->assertStatus(401);
    }
}
