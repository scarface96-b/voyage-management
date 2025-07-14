@extends('layouts.admin')

@section('title', 'Clients')

@section('page-title', 'Clients Management')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div class="flex items-center space-x-4">
        <h3 class="text-lg font-medium text-gray-900">All Clients</h3>
        <span class="bg-gray-100 text-gray-800 text-sm px-2 py-1 rounded-full">{{ $clients->total() ?? 0 }} total</span>
    </div>
    @if(auth()->user()->role->name === 'admin')
    <a href="{{ route('crm.clients.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        New Client
    </a>
    @endif
</div>

<!-- Clients Table -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Véhicules</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($clients as $client)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $client->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $client->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $client->phone }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        @php
                            $vehicleCount = \App\Models\Vehicle::where('owner_type', 'client')->where('owner_id', $client->id)->count();
                        @endphp
                        <div class="flex items-center space-x-2">
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                {{ $vehicleCount }} véhicule(s)
                            </span>
                            <button data-client-id="{{ $client->id }}" data-client-name="{{ $client->name }}" onclick="openAddVehicleModal(this)" 
                                    class="inline-flex items-center px-2 py-1 border border-transparent text-xs font-medium rounded text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Ajouter
                            </button>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="{{ route('crm.clients.edit', $client) }}" class="text-yellow-600 hover:text-yellow-900 mr-4" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('crm.clients.destroy', $client) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this client?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900" title="Delete">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-users text-4xl text-gray-300 mb-2"></i>
                            <p>No clients found</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(isset($clients) && $clients->hasPages())
    <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
        {{ $clients->links() }}
    </div>
    @endif
</div>

<!-- Modal pour ajouter un véhicule -->
<div id="addVehicleModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900" id="modalTitle">Ajouter un véhicule</h3>
                <button onclick="closeAddVehicleModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form id="addVehicleForm" method="POST" action="{{ route('api.vehicles.store') }}">
                @csrf
                <input type="hidden" id="clientId" name="owner_id">
                <input type="hidden" name="owner_type" value="client">
                
                <div class="mb-4">
                    <label for="vehicleName" class="block text-sm font-medium text-gray-700 mb-2">Nom du véhicule</label>
                    <input type="text" id="vehicleName" name="name" required
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Ex: Camion Mercedes">
                </div>
                
                <div class="mb-4">
                    <label for="vehicleType" class="block text-sm font-medium text-gray-700 mb-2">Type de véhicule</label>
                    <select id="vehicleType" name="type" required
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Sélectionner un type</option>
                        <option value="truck">Camion</option>
                        <option value="van">Van</option>
                        <option value="trailer">Remorque</option>
                        <option value="semi_trailer">Semi-remorque</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label for="licensePlate" class="block text-sm font-medium text-gray-700 mb-2">Plaque d'immatriculation</label>
                    <input type="text" id="licensePlate" name="license_plate" required
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Ex: AB-123-CD">
                </div>
                
                <div class="mb-4">
                    <label for="vehicleBrand" class="block text-sm font-medium text-gray-700 mb-2">Marque</label>
                    <input type="text" id="vehicleBrand" name="brand"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Ex: Mercedes, Volvo, Renault">
                </div>
                
                <div class="mb-4">
                    <label for="vehicleModel" class="block text-sm font-medium text-gray-700 mb-2">Modèle</label>
                    <input type="text" id="vehicleModel" name="model"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Ex: Actros, FH">
                </div>
                
                <div class="mb-4">
                    <label for="vehicleStatus" class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                    <select id="vehicleStatus" name="status" required
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="available">Disponible</option>
                        <option value="in_use">En utilisation</option>
                        <option value="maintenance">En maintenance</option>
                        <option value="out_of_service">Hors service</option>
                    </select>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeAddVehicleModal()"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                        Annuler
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                        Ajouter le véhicule
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openAddVehicleModal(button) {
    const clientId = button.getAttribute('data-client-id');
    const clientName = button.getAttribute('data-client-name');
    document.getElementById('clientId').value = clientId;
    document.getElementById('modalTitle').textContent = 'Ajouter un véhicule pour ' + clientName;
    document.getElementById('addVehicleModal').classList.remove('hidden');
}

function closeAddVehicleModal() {
    document.getElementById('addVehicleModal').classList.add('hidden');
    document.getElementById('addVehicleForm').reset();
}

// Gérer la soumission du formulaire
document.getElementById('addVehicleForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
    try {
        const response = await fetch('/api/test/vehicles', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(data)
        });
        
        if (response.ok) {
            closeAddVehicleModal();
            // Recharger la page pour voir les changements
            window.location.reload();
        } else {
            const errorData = await response.json();
            alert('Erreur lors de l\'ajout du véhicule: ' + (errorData.message || 'Erreur inconnue'));
        }
    } catch (error) {
        console.error('Erreur:', error);
        alert('Erreur lors de l\'ajout du véhicule');
    }
});

// Fermer le modal en cliquant à l'extérieur
document.getElementById('addVehicleModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAddVehicleModal();
    }
});
</script>
@endsection
