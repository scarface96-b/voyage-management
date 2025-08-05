<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Interaction;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class CRMController extends Controller
{
    public function index()
    {
        $clients = Client::paginate(10);
        return view('crm.clients.index', compact('clients'));
    }

    public function createClient()
    {
        return view('crm.clients.create');
    }

    public function storeClient(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'type' => 'required|string|in:individual,company',
            'status' => 'required|string|in:active,inactive,suspended',
            'notes' => 'nullable|string',
            'vehicles' => 'nullable|array',
            'vehicles.*.name' => 'required_with:vehicles|string|max:255',
            'vehicles.*.type' => 'required_with:vehicles|string|in:truck,van,trailer,semi_trailer,other',
            'vehicles.*.brand' => 'nullable|string|max:100',
            'vehicles.*.model' => 'nullable|string|max:100',
            'vehicles.*.year' => 'nullable|integer|min:1900|max:2030',
            'vehicles.*.license_plate' => 'nullable|string|max:20',
            'vehicles.*.capacity' => 'nullable|numeric|min:0',
            'vehicles.*.fuel_type' => 'nullable|string|in:diesel,gasoline,electric,hybrid,other',
            'vehicles.*.notes' => 'nullable|string',
        ]);

        // Create the client
        $client = Client::create($request->only(['name', 'phone', 'address', 'type', 'status', 'notes']));

        // Create vehicles if provided
        if ($request->has('vehicles') && is_array($request->vehicles)) {
            foreach ($request->vehicles as $vehicleData) {
                if (!empty($vehicleData['name']) && !empty($vehicleData['type'])) {
                    // Generate registration number
                    $registrationNumber = 'CLI-' . str_pad($client->id, 3, '0', STR_PAD_LEFT) . '-' . 
                                        (Vehicle::where('owner_type', 'client')->where('owner_id', $client->id)->count() + 1) . 
                                        '-' . date('Y');
                    
                    Vehicle::create([
                        'name' => $vehicleData['name'],
                        'type' => $vehicleData['type'],
                        'brand' => $vehicleData['brand'] ?? null,
                        'model' => $vehicleData['model'] ?? null,
                        'year' => $vehicleData['year'] ?? null,
                        'license_plate' => $vehicleData['license_plate'] ?? null,
                        'registration_number' => $registrationNumber,
                        'capacity' => $vehicleData['capacity'] ?? null,
                        'fuel_type' => $vehicleData['fuel_type'] ?? 'diesel',
                        'status' => 'available',
                        'owner_type' => 'client',
                        'owner_id' => $client->id,
                        'gps_enabled' => true,
                        'notes' => $vehicleData['notes'] ?? null,
                    ]);
                }
            }
        }

        $vehicleCount = Vehicle::where('owner_type', 'client')->where('owner_id', $client->id)->count();
        $message = $vehicleCount > 0 
            ? "Client créé avec succès avec {$vehicleCount} véhicule(s)." 
            : 'Client créé avec succès.';

        // Handle JSON requests (from Vue components)
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'client' => $client->load('vehicles'),
            ], 201);
        }

        return redirect()->route('crm.clients.index')->with('success', $message);
    }

    public function showClient(Client $client)
    {
        $interactions = $client->interactions()->orderBy('date', 'desc')->get();
        return view('crm.clients.show', compact('client', 'interactions'));
    }

    public function editClient(Client $client)
    {
        return view('crm.clients.edit', compact('client'));
    }

    public function updateClient(Request $request, Client $client)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'type' => 'required|string|in:individual,company',
            'status' => 'required|string|in:active,inactive,suspended',
            'notes' => 'nullable|string',
        ]);

        $client->update($request->only(['name', 'phone', 'address', 'type', 'status', 'notes']));

        return redirect()->route('crm.clients.index')->with('success', 'Client updated successfully.');
    }

    public function destroyClient(Client $client)
    {
        $client->delete();
        return redirect()->route('crm.clients.index')->with('success', 'Client deleted successfully.');
    }

    // Interactions

    public function createInteraction(Client $client)
    {
        return view('crm.interactions.create', compact('client'));
    }

    public function storeInteraction(Request $request, Client $client)
    {
        $request->validate([
            'type' => 'required|string|max:50',
            'subject' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'date' => 'required|date',
        ]);

        $client->interactions()->create($request->all());

        return redirect()->route('crm.clients.show', $client)->with('success', 'Interaction added successfully.');
    }

    public function editInteraction(Client $client, Interaction $interaction)
    {
        return view('crm.interactions.edit', compact('client', 'interaction'));
    }

    public function updateInteraction(Request $request, Client $client, Interaction $interaction)
    {
        $request->validate([
            'type' => 'required|string|max:50',
            'subject' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'date' => 'required|date',
        ]);

        $interaction->update($request->all());

        return redirect()->route('crm.clients.show', $client)->with('success', 'Interaction updated successfully.');
    }

    public function destroyInteraction(Client $client, Interaction $interaction)
    {
        $interaction->delete();
        return redirect()->route('crm.clients.show', $client)->with('success', 'Interaction deleted successfully.');
    }
}
