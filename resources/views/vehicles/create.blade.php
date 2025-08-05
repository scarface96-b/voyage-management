@extends('layouts.admin')

@section('title', 'Créer un Nouveau Véhicule')
@section('page-title', 'Créer un Nouveau Véhicule')

@section('content')
<div class="mb-6">
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                    <svg class="w-3 h-3 mr-2.5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z"/>
                    </svg>
                    Dashboard
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-3 h-3 text-gray-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <a href="{{ route('vehicles.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">Véhicules</a>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-3 h-3 text-gray-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Nouveau</span>
                </div>
            </li>
        </ol>
    </nav>
</div>

<div class="bg-white rounded-lg shadow-sm">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-medium text-gray-900">Informations du Véhicule</h3>
        <p class="mt-1 text-sm text-gray-600">Créez un nouveau véhicule pour votre flotte.</p>
    </div>

    <form action="{{ route('vehicles.store') }}" method="POST" class="p-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Nom du véhicule -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Nom du véhicule <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror"
                    placeholder="Ex: Camion-001" required>
                @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Type de véhicule -->
            <div>
                <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                    Type de véhicule <span class="text-red-500">*</span>
                </label>
                <select name="type" id="type" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('type') border-red-500 @enderror" required>
                    <option value="">Sélectionner un type</option>
                    <option value="truck" {{ old('type') === 'truck' ? 'selected' : '' }}>Camion</option>
                    <option value="van" {{ old('type') === 'van' ? 'selected' : '' }}>Fourgon</option>
                    <option value="trailer" {{ old('type') === 'trailer' ? 'selected' : '' }}>Remorque</option>
                    <option value="semi_trailer" {{ old('type') === 'semi_trailer' ? 'selected' : '' }}>Semi-remorque</option>
                </select>
                @error('type')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Marque -->
            <div>
                <label for="brand" class="block text-sm font-medium text-gray-700 mb-2">
                    Marque <span class="text-red-500">*</span>
                </label>
                <input type="text" name="brand" id="brand" value="{{ old('brand') }}" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('brand') border-red-500 @enderror"
                    placeholder="Ex: Mercedes, Volvo, Renault" required>
                @error('brand')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Modèle -->
            <div>
                <label for="model" class="block text-sm font-medium text-gray-700 mb-2">
                    Modèle <span class="text-red-500">*</span>
                </label>
                <input type="text" name="model" id="model" value="{{ old('model') }}" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('model') border-red-500 @enderror"
                    placeholder="Ex: Actros, FH16, Master" required>
                @error('model')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Immatriculation -->
            <div>
                <label for="registration_number" class="block text-sm font-medium text-gray-700 mb-2">
                    Immatriculation <span class="text-red-500">*</span>
                </label>
                <input type="text" name="registration_number" id="registration_number" value="{{ old('registration_number') }}" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('registration_number') border-red-500 @enderror"
                    placeholder="Ex: AB-123-CD" required>
                @error('registration_number')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Année -->
            <div>
                <label for="year" class="block text-sm font-medium text-gray-700 mb-2">
                    Année <span class="text-red-500">*</span>
                </label>
                <input type="number" name="year" id="year" value="{{ old('year', date('Y')) }}" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('year') border-red-500 @enderror"
                    min="1900" max="{{ date('Y') }}" required>
                @error('year')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Statut -->
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                    Statut <span class="text-red-500">*</span>
                </label>
                <select name="status" id="status" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('status') border-red-500 @enderror" required>
                    <option value="available" {{ old('status') === 'available' ? 'selected' : '' }}>Disponible</option>
                    <option value="in_use" {{ old('status') === 'in_use' ? 'selected' : '' }}>En utilisation</option>
                    <option value="maintenance" {{ old('status') === 'maintenance' ? 'selected' : '' }}>En maintenance</option>
                    <option value="out_of_service" {{ old('status') === 'out_of_service' ? 'selected' : '' }}>Hors service</option>
                </select>
                @error('status')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Type de propriétaire -->
            <div>
                <label for="owner_type" class="block text-sm font-medium text-gray-700 mb-2">
                    Type de propriétaire <span class="text-red-500">*</span>
                </label>
                <select name="owner_type" id="owner_type" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('owner_type') border-red-500 @enderror" 
                    required onchange="toggleOwnerSelect()">
                    <option value="">Sélectionner le type</option>
                    <option value="company" {{ old('owner_type') === 'company' ? 'selected' : '' }}>Entreprise</option>
                    <option value="client" {{ old('owner_type') === 'client' ? 'selected' : '' }}>Client</option>
                    <option value="subcontractor" {{ old('owner_type') === 'subcontractor' ? 'selected' : '' }}>Sous-traitant</option>
                </select>
                @error('owner_type')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Sélection du propriétaire -->
        <div class="mt-6">
            <!-- Client -->
            <div id="client_select" class="hidden">
                <label for="client_id" class="block text-sm font-medium text-gray-700 mb-2">
                    Client propriétaire <span class="text-red-500">*</span>
                </label>
                <select name="owner_id" id="client_id" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Sélectionner un client</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ old('owner_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->name }} ({{ $client->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Sous-traitant -->
            <div id="subcontractor_select" class="hidden">
                <label for="subcontractor_id" class="block text-sm font-medium text-gray-700 mb-2">
                    Sous-traitant propriétaire <span class="text-red-500">*</span>
                </label>
                <select name="owner_id" id="subcontractor_id" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Sélectionner un sous-traitant</option>
                    @foreach($subcontractors as $subcontractor)
                        <option value="{{ $subcontractor->id }}" {{ old('owner_id') == $subcontractor->id ? 'selected' : '' }}>
                            {{ $subcontractor->name }} ({{ $subcontractor->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            @error('owner_id')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
            <a href="{{ route('vehicles.index') }}" 
               class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Annuler
            </a>
            <button type="submit" 
                    class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Créer le Véhicule
            </button>
        </div>
    </form>
</div>

<script>
function toggleOwnerSelect() {
    const ownerType = document.getElementById('owner_type').value;
    const clientSelect = document.getElementById('client_select');
    const subcontractorSelect = document.getElementById('subcontractor_select');
    
    // Cacher tous les selects
    clientSelect.classList.add('hidden');
    subcontractorSelect.classList.add('hidden');
    
    // Désactiver tous les selects
    document.getElementById('client_id').disabled = true;
    document.getElementById('subcontractor_id').disabled = true;
    
    // Afficher et activer le select approprié
    if (ownerType === 'client') {
        clientSelect.classList.remove('hidden');
        document.getElementById('client_id').disabled = false;
        document.getElementById('client_id').name = 'owner_id';
        document.getElementById('subcontractor_id').name = '';
    } else if (ownerType === 'subcontractor') {
        subcontractorSelect.classList.remove('hidden');
        document.getElementById('subcontractor_id').disabled = false;
        document.getElementById('subcontractor_id').name = 'owner_id';
        document.getElementById('client_id').name = '';
    } else {
        // Pour company, pas de propriétaire spécifique
        document.getElementById('client_id').name = '';
        document.getElementById('subcontractor_id').name = '';
    }
}

// Initialiser au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    toggleOwnerSelect();
});
</script>
@endsection
