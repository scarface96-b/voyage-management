@extends('layouts.admin')

@section('title', 'Vehicles')

@section('page-title', 'Vehicles Management')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h3 class="text-lg font-medium text-gray-900">All Vehicles</h3>
    <a href="{{ route('vehicles.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        New Vehicle
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registration</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Owner</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($vehicles as $vehicle)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10">
                                <div class="h-10 w-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                    <span class="text-sm font-medium text-white">
                                        {{ strtoupper(substr($vehicle->name, 0, 2)) }}
                                    </span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">{{ $vehicle->name }}</div>
                                <div class="text-sm text-gray-500">{{ $vehicle->brand ?? 'N/A' }} {{ $vehicle->model ?? '' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $vehicle->registration_number ?? $vehicle->license_plate ?? 'N/A' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($vehicle->type === 'truck') bg-blue-100 text-blue-800
                            @elseif($vehicle->type === 'van') bg-green-100 text-green-800
                            @elseif($vehicle->type === 'trailer') bg-yellow-100 text-yellow-800
                            @elseif($vehicle->type === 'semi_trailer') bg-purple-100 text-purple-800
                            @else bg-gray-100 text-gray-800 @endif">
                            @switch($vehicle->type)
                                @case('truck') Camion @break
                                @case('van') Fourgon @break
                                @case('trailer') Remorque @break
                                @case('semi_trailer') Semi-remorque @break
                                @default {{ ucfirst($vehicle->type) }}
                            @endswitch
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        @if($vehicle->owner_type === 'client' && $vehicle->clientOwner)
                            <div class="flex items-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mr-2">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                    </svg>
                                    Client
                                </span>
                                <span class="font-medium text-gray-900">{{ $vehicle->clientOwner->name }}</span>
                            </div>
                        @elseif($vehicle->owner_type === 'company')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-6a1 1 0 00-1-1H9a1 1 0 00-1 1v6a1 1 0 01-1 1H4a1 1 0 110-2V4z" clip-rule="evenodd"></path>
                                </svg>
                                Entreprise
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                Non assigné
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex items-center space-x-2">
                            <!-- Edit Button -->
                            <a href="{{ route('vehicles.edit', $vehicle) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Edit
                            </a>
                            
                            <!-- Details Button -->
                            <a href="{{ route('vehicles.show', $vehicle) }}" class="inline-flex items-center px-3 py-2 border border-transparent rounded-md text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                                Details
                            </a>
                            
                            <!-- Delete Button -->
                            <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce véhicule ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-red-500 text-white hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200" title="Supprimer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                            
                            <!-- 3-Dot Menu Button (Opens Modal Popup) -->
                            <button type="button" 
                                    class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors duration-200 vehicle-popup-btn" 
                                    title="Plus d'options"
                                    data-vehicle-id="{{ $vehicle->id }}"
                                    data-vehicle-name="{{ $vehicle->name }}"
                                    data-vehicle-brand="{{ $vehicle->brand ?? '' }}"
                                    data-vehicle-model="{{ $vehicle->model ?? '' }}"
                                    data-vehicle-year="{{ $vehicle->year ?? '' }}"
                                    data-vehicle-status="{{ $vehicle->status ?? 'available' }}"
                                    data-vehicle-owner-type="{{ $vehicle->owner_type ?? '' }}"
                                    data-vehicle-created="{{ $vehicle->created_at }}"
                                    data-vehicle-updated="{{ $vehicle->updated_at }}">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                </svg>
                            </button>
                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-truck text-4xl text-gray-300 mb-2"></i>
                            <p>No vehicles found</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if($vehicles->hasPages())
        <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
            {{ $vehicles->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Vehicle Actions Modal -->
<div id="vehicleActionsModal" class="fixed inset-0 bg-black bg-opacity-50 overflow-y-auto h-full w-full z-[9999] hidden">
    <div class="relative top-20 mx-auto p-0 border w-96 shadow-lg rounded-lg bg-white">
        <!-- Modal Header -->
        <div class="text-center py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Actions Véhicule</h3>
            <p id="vehicleName" class="text-sm text-gray-600 mt-1">Nom du véhicule</p>
        </div>

        <!-- Modal Content -->
        <div class="py-2">
            <!-- Créer un Voyage -->
            <button onclick="createVoyage()" class="w-full flex items-center px-6 py-4 hover:bg-gray-50 transition-colors duration-150">
                <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center mr-4">
                    <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                        <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1V8a1 1 0 00-1-1h-3z"/>
                    </svg>
                </div>
                <span class="text-gray-700 font-medium">Créer un Voyage</span>
            </button>

            <!-- Voir Maintenance -->
            <button onclick="viewMaintenance()" class="w-full flex items-center px-6 py-4 hover:bg-gray-50 transition-colors duration-150">
                <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center mr-4">
                    <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <span class="text-gray-700 font-medium">Voir Maintenance</span>
            </button>

            <!-- Ajouter Maintenance -->
            <button onclick="addMaintenance()" class="w-full flex items-center px-6 py-4 hover:bg-gray-50 transition-colors duration-150">
                <div class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center mr-4">
                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <span class="text-gray-700 font-medium">Ajouter Maintenance</span>
            </button>

            <!-- Modifier Véhicule -->
            <a id="editLink" href="#" class="w-full flex items-center px-6 py-4 hover:bg-gray-50 transition-colors duration-150">
                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center mr-4">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <span class="text-gray-700 font-medium">Modifier Véhicule</span>
            </a>

            <!-- Dupliquer -->
            <button onclick="duplicateVehicle()" class="w-full flex items-center px-6 py-4 hover:bg-gray-50 transition-colors duration-150">
                <div class="w-8 h-8 rounded-full bg-yellow-100 flex items-center justify-center mr-4">
                    <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <span class="text-gray-700 font-medium">Dupliquer</span>
            </button>

            <!-- Separator -->
            <div class="border-t border-gray-200 my-2"></div>

            <!-- Supprimer Véhicule -->
            <button onclick="deleteVehicleAction()" class="w-full flex items-center px-6 py-4 hover:bg-red-50 transition-colors duration-150">
                <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center mr-4">
                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </div>
                <span class="text-red-600 font-medium">Supprimer Véhicule</span>
            </button>
        </div>

        <!-- Modal Footer -->
        <div class="border-t border-gray-200 p-4">
            <button onclick="closeVehicleActionsModal()" class="w-full py-2 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-md transition-colors duration-150">
                Fermer
            </button>
        </div>
    </div>
</div>

<script>
let currentVehicle = null;

function openVehicleActionsModal(vehicle) {
    currentVehicle = vehicle;
    
    // Update modal title
    document.getElementById('modalTitle').textContent = `Actions pour ${vehicle.name || 'Véhicule'}`;
    
    // Update vehicle info
    document.getElementById('vehicleName').textContent = vehicle.name || 'N/A';
    document.getElementById('vehicleDetails').textContent = `${vehicle.brand || ''} ${vehicle.model || ''} (${vehicle.year || 'N/A'})`;
    
    // Update vehicle icon color
    const vehicleIcon = document.getElementById('vehicleIcon');
    if (vehicle.owner_type === 'client') {
        vehicleIcon.className = 'h-10 w-10 rounded-lg flex items-center justify-center bg-green-500';
    } else {
        vehicleIcon.className = 'h-10 w-10 rounded-lg flex items-center justify-center bg-blue-500';
    }
    
    // Update status
    const statusElement = document.getElementById('vehicleStatus');
    const statusText = getStatusText(vehicle.status);
    const statusClass = getStatusClass(vehicle.status);
    
    statusElement.textContent = statusText;
    statusElement.className = `inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium mt-1 ${statusClass}`;
    
    // Update links
    document.getElementById('editLink').href = `/vehicles/${vehicle.id}/edit`;
    document.getElementById('detailsLink').href = `/vehicles/${vehicle.id}`;
    
    // Show modal
    document.getElementById('vehicleActionsModal').classList.remove('hidden');
}

function closeVehicleActionsModal() {
    document.getElementById('vehicleActionsModal').classList.add('hidden');
    currentVehicle = null;
}

function getStatusText(status) {
    const texts = {
        'available': 'Disponible',
        'in_use': 'En utilisation',
        'maintenance': 'En maintenance',
        'out_of_service': 'Hors service'
    };
    return texts[status] || status || 'N/A';
}

function getStatusClass(status) {
    const classes = {
        'available': 'bg-green-100 text-green-800',
        'in_use': 'bg-blue-100 text-blue-800',
        'maintenance': 'bg-yellow-100 text-yellow-800',
        'out_of_service': 'bg-red-100 text-red-800'
    };
    return classes[status] || 'bg-gray-100 text-gray-800';
}

function createVoyage() {
    alert(`Créer un voyage pour: ${currentVehicle.name || 'Véhicule'}`);
    closeVehicleActionsModal();
}

function viewMaintenance() {
    alert(`Voir maintenance pour: ${currentVehicle.name || 'Véhicule'}`);
    closeVehicleActionsModal();
}

function addMaintenance() {
    alert(`Ajouter maintenance pour: ${currentVehicle.name || 'Véhicule'}`);
    closeVehicleActionsModal();
}

function duplicateVehicle() {
    alert(`Dupliquer le véhicule: ${currentVehicle.name || 'Véhicule'}`);
    closeVehicleActionsModal();
}

function deleteVehicleAction() {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce véhicule?')) {
        // Create a form and submit it for deletion
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/vehicles/${currentVehicle.id}`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        
        form.appendChild(csrfToken);
        form.appendChild(methodField);
        document.body.appendChild(form);
        form.submit();
    }
}

// Add event listeners for vehicle popup buttons
document.addEventListener('DOMContentLoaded', function() {
    document.addEventListener('click', function(e) {
        // Close modal when clicking outside
        if (e.target.id === 'vehicleActionsModal') {
            closeVehicleActionsModal();
            return;
        }
        
        if (e.target.classList.contains('vehicle-popup-btn') || e.target.closest('.vehicle-popup-btn')) {
            e.preventDefault();
            e.stopPropagation();
            
            const button = e.target.classList.contains('vehicle-popup-btn') ? e.target : e.target.closest('.vehicle-popup-btn');
            
            const vehicleData = {
                id: button.dataset.vehicleId,
                name: button.dataset.vehicleName,
                brand: button.dataset.vehicleBrand,
                model: button.dataset.vehicleModel,
                year: button.dataset.vehicleYear,
                status: button.dataset.vehicleStatus,
                owner_type: button.dataset.vehicleOwnerType,
                created_at: button.dataset.vehicleCreated,
                updated_at: button.dataset.vehicleUpdated
            };
            
            console.log('Opening modal for vehicle:', vehicleData.name);
            openVehicleActionsModal(vehicleData);
        }
    });
});
</script>

@endsection
