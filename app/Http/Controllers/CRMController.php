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
            'email' => 'nullable|email|unique:clients,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
            'vehicles' => 'nullable|string', // JSON string of vehicles
        ]);

        // Create the client
        $client = Client::create($request->only(['name', 'email', 'phone', 'address', 'notes']));

        // Handle vehicles if provided
        if ($request->vehicles) {
            $vehicles = json_decode($request->vehicles, true);
            if (is_array($vehicles)) {
                foreach ($vehicles as $vehicleData) {
                    Vehicle::create([
                        'name' => $vehicleData['name'],
                        'type' => $vehicleData['type'],
                        'license_plate' => $vehicleData['license_plate'],
                        'brand' => $vehicleData['brand'] ?? null,
                        'model' => $vehicleData['model'] ?? null,
                        'status' => $vehicleData['status'],
                        'owner_type' => 'client',
                        'owner_id' => $client->id,
                    ]);
                }
            }
        }

        return redirect()->route('crm.clients.index')->with('success', 'Client et véhicules créés avec succès.');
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
            'email' => 'nullable|email|unique:clients,email,' . $client->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $client->update($request->all());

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
