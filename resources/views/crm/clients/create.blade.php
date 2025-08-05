@extends('layouts.admin')

@section('title', 'Créer un Nouveau Client')
@section('page-title', 'Créer un Nouveau Client')

@section('content')
<div x-data="clientForm()" class="space-y-6">
    <!-- Informations du Client -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Informations du Client</h3>
        <form action="{{ route('crm.clients.store') }}" method="POST" class="space-y-6">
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

                <!-- Type -->
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700">Type *</label>
                    <select name="type" id="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        <option value="">Sélectionner un type</option>
                        <option value="individual" {{ old('type') == 'individual' ? 'selected' : '' }}>Particulier</option>
                        <option value="company" {{ old('type') == 'company' ? 'selected' : '' }}>Entreprise</option>
                    </select>
                    @error('type')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Statut *</label>
                    <select name="status" id="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        <option value="">Sélectionner un statut</option>
                        <option value="active" {{ old('status') == 'active' || old('status') == '' ? 'selected' : '' }}>Actif</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactif</option>
                        <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>Suspendu</option>
                    </select>
                    @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Section Véhicules -->
            <div class="border-t border-gray-200 pt-6">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-lg font-medium text-gray-900">Véhicules du Client</h4>
                    <button type="button" @click="showModal = true" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Ajouter Véhicule
                    </button>
                </div>
                
                <div class="space-y-4">
                    <template x-for="(vehicle, index) in vehicles" :key="index">
                        <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <h5 class="font-medium text-gray-900" x-text="vehicle.name"></h5>
                                    <div class="mt-1 text-sm text-gray-600">
                                        <span class="inline-block mr-4">Type: <span x-text="getTypeLabel(vehicle.type)"></span></span>
                                        <span x-show="vehicle.brand" class="inline-block mr-4">Marque: <span x-text="vehicle.brand"></span></span>
                                        <span x-show="vehicle.model" class="inline-block mr-4">Modèle: <span x-text="vehicle.model"></span></span>
                                        <span x-show="vehicle.year" class="inline-block mr-4">Année: <span x-text="vehicle.year"></span></span>
                                    </div>
                                    <div x-show="vehicle.license_plate" class="mt-1 text-sm text-gray-600">
                                        Plaque: <span x-text="vehicle.license_plate"></span>
                                    </div>
                                    <div x-show="vehicle.capacity" class="mt-1 text-sm text-gray-600">
                                        Capacité: <span x-text="vehicle.capacity"></span> tonnes
                                    </div>
                                </div>
                                <button type="button" @click="removeVehicle(index)" class="ml-4 text-red-600 hover:text-red-800">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                            <!-- Hidden inputs for form submission -->
                            <input type="hidden" :name="`vehicles[${index}][name]`" :value="vehicle.name">
                            <input type="hidden" :name="`vehicles[${index}][type]`" :value="vehicle.type">
                            <input type="hidden" :name="`vehicles[${index}][brand]`" :value="vehicle.brand">
                            <input type="hidden" :name="`vehicles[${index}][model]`" :value="vehicle.model">
                            <input type="hidden" :name="`vehicles[${index}][year]`" :value="vehicle.year">
                            <input type="hidden" :name="`vehicles[${index}][license_plate]`" :value="vehicle.license_plate">
                            <input type="hidden" :name="`vehicles[${index}][capacity]`" :value="vehicle.capacity">
                            <input type="hidden" :name="`vehicles[${index}][fuel_type]`" :value="vehicle.fuel_type">
                            <input type="hidden" :name="`vehicles[${index}][notes]`" :value="vehicle.notes">
                        </div>
                    </template>
                </div>
                
                <div x-show="vehicles.length === 0" class="text-center py-8 text-gray-500">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    <p class="mt-2">Aucun véhicule ajouté</p>
                    <p class="text-sm">Cliquez sur "Ajouter Véhicule" pour commencer</p>
                </div>
            </div>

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

    <!-- Modal pour ajouter un véhicule -->
    <div x-show="showModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" x-transition>
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Ajouter un Véhicule</h3>
                    <button type="button" @click="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <form @submit.prevent="addVehicle()" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="vehicle_name" class="block text-sm font-medium text-gray-700">Nom du Véhicule *</label>
                            <input type="text" x-model="currentVehicle.name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>
                        
                        <div>
                            <label for="vehicle_type" class="block text-sm font-medium text-gray-700">Type *</label>
                            <select x-model="currentVehicle.type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <option value="">Sélectionner un type</option>
                                <option value="truck">Camion</option>
                                <option value="van">Fourgon</option>
                                <option value="trailer">Remorque</option>
                                <option value="semi_trailer">Semi-remorque</option>
                                <option value="other">Autre</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="vehicle_brand" class="block text-sm font-medium text-gray-700">Marque</label>
                            <input type="text" x-model="currentVehicle.brand" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label for="vehicle_model" class="block text-sm font-medium text-gray-700">Modèle</label>
                            <input type="text" x-model="currentVehicle.model" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label for="vehicle_year" class="block text-sm font-medium text-gray-700">Année</label>
                            <input type="number" x-model="currentVehicle.year" min="1900" max="2030" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label for="vehicle_license_plate" class="block text-sm font-medium text-gray-700">Plaque d'immatriculation</label>
                            <input type="text" x-model="currentVehicle.license_plate" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label for="vehicle_capacity" class="block text-sm font-medium text-gray-700">Capacité (tonnes)</label>
                            <input type="number" x-model="currentVehicle.capacity" step="0.1" min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label for="vehicle_fuel_type" class="block text-sm font-medium text-gray-700">Type de carburant</label>
                            <select x-model="currentVehicle.fuel_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="diesel">Diesel</option>
                                <option value="gasoline">Essence</option>
                                <option value="electric">Électrique</option>
                                <option value="hybrid">Hybride</option>
                                <option value="other">Autre</option>
                            </select>
                        </div>
                    </div>
                    
                    <div>
                        <label for="vehicle_notes" class="block text-sm font-medium text-gray-700">Notes</label>
                        <textarea x-model="currentVehicle.notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                    </div>
                    
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" @click="closeModal()" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                            Annuler
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-md bg-green-600 text-white text-sm font-medium hover:bg-green-700">
                            Ajouter Véhicule
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function clientForm() {
    return {
        showModal: false,
        vehicles: [],
        currentVehicle: {
            name: '',
            type: '',
            brand: '',
            model: '',
            year: '',
            license_plate: '',
            capacity: '',
            fuel_type: 'diesel',
            notes: ''
        },
        
        addVehicle() {
            if (!this.currentVehicle.name || !this.currentVehicle.type) {
                alert('Veuillez remplir au moins le nom et le type du véhicule.');
                return;
            }
            
            this.vehicles.push({ ...this.currentVehicle });
            this.closeModal();
        },
        
        removeVehicle(index) {
            this.vehicles.splice(index, 1);
        },
        
        closeModal() {
            this.showModal = false;
            this.currentVehicle = {
                name: '',
                type: '',
                brand: '',
                model: '',
                year: '',
                license_plate: '',
                capacity: '',
                fuel_type: 'diesel',
                notes: ''
            };
        },
        
        getTypeLabel(type) {
            const types = {
                'truck': 'Camion',
                'van': 'Fourgon',
                'trailer': 'Remorque',
                'semi_trailer': 'Semi-remorque',
                'other': 'Autre'
            };
            return types[type] || type;
        },
        
        submitForm(event) {
            // Let the form submit normally - the hidden inputs will be included
        }
    }
}
</script>
@endsection
