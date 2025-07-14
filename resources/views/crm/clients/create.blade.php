@extends('layouts.admin')

@section('title', 'Créer un Nouveau Client')
@section('page-title', 'Créer un Nouveau Client')

@section('content')
<div class="space-y-6">
    <!-- Informations du Client -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Informations du Client</h3>
        <form action="{{ route('crm.clients.store') }}" method="POST" class="space-y-6" id="clientForm">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nom -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nom</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Téléphone -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700">Téléphone</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Adresse -->
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700">Adresse</label>
                    <input type="text" name="address" id="address" value="{{ old('address') }}" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('address')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Hidden field for vehicles -->
            <input type="hidden" name="vehicles" id="vehiclesData" value="">

            <div class="flex justify-end space-x-3">
                <a href="{{ route('crm.clients.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600">
                    Annuler
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 rounded-md bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600 shadow">
                    Créer le Client
                </button>
            </div>
        </form>
    </div>

    <!-- Section Véhicules -->
    <div class="bg-white rounded-lg shadow-lg border border-gray-200 p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-xl font-semibold text-gray-900 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1V8a1 1 0 00-1-1h-3z"></path>
                    </svg>
                    Véhicules du Client
                </h3>
                <p class="text-sm text-gray-500 mt-1">Ajoutez les véhicules appartenant à ce client</p>
            </div>
            <button type="button" onclick="openAddVehicleModal()" 
                    class="inline-flex items-center px-6 py-3 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transform hover:scale-105 transition-all duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                + Ajouter Véhicule
            </button>
        </div>

        <!-- Liste des véhicules -->
        <div id="vehiclesList" class="space-y-3">
            <div id="noVehicles" class="text-center py-8 text-gray-500">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                <p class="mt-2">Aucun véhicule ajouté</p>
                <p class="text-sm">Cliquez sur "Ajouter un Véhicule" pour commencer</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour ajouter un véhicule -->
<div id="addVehicleModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Ajouter un Véhicule</h3>
                <button onclick="closeAddVehicleModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form id="addVehicleForm">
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
let vehicles = [];

function openAddVehicleModal() {
    document.getElementById('addVehicleModal').classList.remove('hidden');
}

function closeAddVehicleModal() {
    document.getElementById('addVehicleModal').classList.add('hidden');
    document.getElementById('addVehicleForm').reset();
}

function addVehicle(vehicleData) {
    vehicles.push(vehicleData);
    updateVehiclesList();
    updateVehiclesData();
}

function removeVehicle(index) {
    vehicles.splice(index, 1);
    updateVehiclesList();
    updateVehiclesData();
}

function updateVehiclesList() {
    const vehiclesList = document.getElementById('vehiclesList');
    const noVehicles = document.getElementById('noVehicles');
    
    if (vehicles.length === 0) {
        noVehicles.style.display = 'block';
        return;
    }
    
    noVehicles.style.display = 'none';
    
    let html = '';
    vehicles.forEach((vehicle, index) => {
        html += `
            <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-2">
                            <h4 class="font-medium text-gray-900">${vehicle.name}</h4>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                ${getTypeLabel(vehicle.type)}
                            </span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getStatusColor(vehicle.status)}">
                                ${getStatusLabel(vehicle.status)}
                            </span>
                        </div>
                        <div class="text-sm text-gray-600 space-y-1">
                            <p><strong>Plaque:</strong> ${vehicle.license_plate}</p>
            ${vehicle.brand ? '<p><strong>Marque:</strong> ' + vehicle.brand + '</p>' : ''}
            ${vehicle.model ? '<p><strong>Modèle:</strong> ' + vehicle.model + '</p>' : ''}
                        </div>
                    </div>
                    <button onclick="removeVehicle(${index})" class="text-red-600 hover:text-red-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        `;
    });
    
    vehiclesList.innerHTML = html;
}

function updateVehiclesData() {
    document.getElementById('vehiclesData').value = JSON.stringify(vehicles);
}

function getTypeLabel(type) {
    const types = {
        'truck': 'Camion',
        'van': 'Van',
        'trailer': 'Remorque',
        'semi_trailer': 'Semi-remorque'
    };
    return types[type] || type;
}

function getStatusLabel(status) {
    const statuses = {
        'available': 'Disponible',
        'in_use': 'En utilisation',
        'maintenance': 'En maintenance',
        'out_of_service': 'Hors service'
    };
    return statuses[status] || status;
}

function getStatusColor(status) {
    const colors = {
        'available': 'bg-green-100 text-green-800',
        'in_use': 'bg-yellow-100 text-yellow-800',
        'maintenance': 'bg-orange-100 text-orange-800',
        'out_of_service': 'bg-red-100 text-red-800'
    };
    return colors[status] || 'bg-gray-100 text-gray-800';
}

// Gérer la soumission du formulaire d'ajout de véhicule
document.getElementById('addVehicleForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const vehicleData = {
        name: formData.get('name'),
        type: formData.get('type'),
        license_plate: formData.get('license_plate'),
        brand: formData.get('brand') || '',
        model: formData.get('model') || '',
        status: formData.get('status')
    };
    
    addVehicle(vehicleData);
    closeAddVehicleModal();
});

// Fermer le modal en cliquant à l'extérieur
document.getElementById('addVehicleModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAddVehicleModal();
    }
});
</script>
@endsection
