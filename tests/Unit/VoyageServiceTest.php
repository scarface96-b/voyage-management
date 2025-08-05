<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\VoyageService;
use App\Models\Voyage;
use App\Models\Client;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

class VoyageServiceTest extends TestCase
{
    use RefreshDatabase;

    protected VoyageService $voyageService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->voyageService = $this->app->make(VoyageService::class);
    }

    /** @test */
    public function it_creates_a_new_voyage_with_default_values()
    {
        $client = Client::factory()->create();
        $vehicle = Vehicle::factory()->create();
        $driver = User::factory()->create();

        $data = [
            'client_id' => $client->id,
            'assigned_vehicle_id' => $vehicle->id,
            'sous_traitant_id' => $driver->id,
            'date_recu' => now()->toDateString(),
            'id_facture' => 'TEST-001',
            'depart' => 'Paris',
            'arrivee' => 'Lyon',
            'poids' => 1000,
            'volume' => 50,
            'prix' => 500,
        ];

        $voyage = $this->voyageService->createVoyage($data);

        $this->assertInstanceOf(Voyage::class, $voyage);
        $this->assertDatabaseHas('voyages', [
            'id' => $voyage->id,
            'client_id' => $client->id,
            'sous_traitant_id' => $driver->id,
            'status' => Voyage::STATUS_INITIAL,
            'status_doc' => Voyage::DOC_PUBLISHED,
            'status_div' => Voyage::DIV_NOT_CONFIRMED,
            'status_voyage' => Voyage::VOYAGE_INITIAL,
            'special_refrigerated' => false,
            'special_dangerous' => false,
            'special_fragile' => false,
        ]);
    }

    /** @test */
    public function it_creates_voyage_with_driver_notification()
    {
        $client = Client::factory()->create();
        $vehicle = Vehicle::factory()->create();
        $driver = User::factory()->create();

        $data = [
            'client_id' => $client->id,
            'assigned_vehicle_id' => $vehicle->id,
            'sous_traitant_id' => $driver->id,
            'date_recu' => now()->toDateString(),
            'id_facture' => 'TEST-002',
            'depart' => 'Marseille',
            'arrivee' => 'Toulouse',
            'poids' => 2000,
            'volume' => 75,
            'prix' => 750,
        ];

        $voyage = $this->voyageService->createVoyage($data);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $driver->id,
            'voyage_id' => $voyage->id,
        ]);
    }

    /** @test */
    public function it_validates_attribution_successfully()
    {
        $voyage = Voyage::factory()->create(['status' => Voyage::STATUS_ATTRIBUE]);

        $result = $this->voyageService->validateAttribution($voyage);

        $this->assertTrue($result);
        $this->assertDatabaseHas('voyages', [
            'id' => $voyage->id,
            'status' => Voyage::STATUS_RECU_ATTRIBUTION,
        ]);
    }

    /** @test */
    public function it_returns_false_when_attribution_cannot_be_validated()
    {
        $voyage = Voyage::factory()->create(['status' => Voyage::STATUS_COMPLET]);

        $result = $this->voyageService->validateAttribution($voyage);

        $this->assertFalse($result);
    }

    /** @test */
    public function it_validates_decrochage_successfully()
    {
        $voyage = Voyage::factory()->create(['status' => Voyage::STATUS_RECU_ATTRIBUTION]);

        $result = $this->voyageService->validateDecrochage($voyage);

        $this->assertTrue($result);
        $this->assertDatabaseHas('voyages', [
            'id' => $voyage->id,
            'status' => Voyage::STATUS_DECROCHAGE,
        ]);
    }

    /** @test */
    public function it_returns_false_when_decrochage_cannot_be_validated()
    {
        $voyage = Voyage::factory()->create(['status' => Voyage::STATUS_COMPLET]);

        $result = $this->voyageService->validateDecrochage($voyage);

        $this->assertFalse($result);
    }

    /** @test */
    public function it_validates_cmr_reception_successfully()
    {
        $voyage = Voyage::factory()->create(['status' => Voyage::STATUS_DECROCHAGE]);

        $result = $this->voyageService->validateCmrReception($voyage, 'cmr1');

        $this->assertTrue($result);
    }

    /** @test */
    public function it_returns_false_for_invalid_cmr_type()
    {
        $voyage = Voyage::factory()->create(['status' => Voyage::STATUS_DECROCHAGE]);

        $result = $this->voyageService->validateCmrReception($voyage, 'invalid');

        $this->assertFalse($result);
    }

    /** @test */
    public function it_returns_false_when_cmr_cannot_be_validated()
    {
        $voyage = Voyage::factory()->create(['status' => Voyage::STATUS_COMPLET]);

        $result = $this->voyageService->validateCmrReception($voyage, 'cmr1');

        $this->assertFalse($result);
    }
}
