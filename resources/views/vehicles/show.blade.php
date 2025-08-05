@extends('layouts.admin')

@section('title', 'Détails du Véhicule')

@section('page-title', 'Détails du Véhicule')

@section('content')
<div class="space-y-6">
    <!-- Vehicle Information Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-medium text-gray-900">{{ $vehicle->name }}</h3>
            <div class="flex space-x-3">
                <a href="{{ route('vehicles.edit', $vehicle) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-yellow-600 hover:bg-yellow-700">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Modifier
                </a>
                <a href="{{ route('vehicles.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    Retour à la liste
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Basic Information -->
            <div class="space-y-4">
                <h4 class="text-md font-medium text-gray-900 border-b border-gray-200 pb-2">Informations de base</h4>
                
                <div>
                    <label class="block text-sm font-medium text-gray-500">Nom</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $vehicle->name ?? 'N/A' }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500">Type</label>
                    <p class="mt-1">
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
                                @default {{ ucfirst($vehicle->type ?? 'N/A') }}
                            @endswitch
                        </span>
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500">Marque</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $vehicle->brand ?? 'N/A' }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500">Modèle</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $vehicle->model ?? 'N/A' }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500">Année</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $vehicle->year ?? 'N/A' }}</p>
                </div>
            </div>

            <!-- Registration & Technical -->
            <div class="space-y-4">
                <h4 class="text-md font-medium text-gray-900 border-b border-gray-200 pb-2">Immatriculation & Technique</h4>
                
                <div>
                    <label class="block text-sm font-medium text-gray-500">Numéro d'immatriculation</label>
                    <p class="mt-1 text-sm text-gray-900 font-mono bg-gray-50 px-2 py-1 rounded">
                        {{ $vehicle->registration_number ?? $vehicle->license_plate ?? 'N/A' }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500">Plaque d'immatriculation</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $vehicle->license_plate ?? 'N/A' }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500">Capacité</label>
                    <p class="mt-1 text-sm text-gray-900">
                        {{ $vehicle->capacity ? $vehicle->capacity . ' tonnes' : 'N/A' }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500">Type de carburant</label>
                    <p class="mt-1 text-sm text-gray-900">
                        @switch($vehicle->fuel_type)
                            @case('diesel') Diesel @break
                            @case('gasoline') Essence @break
                            @case('electric') Électrique @break
                            @case('hybrid') Hybride @break
                            @default {{ ucfirst($vehicle->fuel_type ?? 'N/A') }}
                        @endswitch
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500">Statut</label>
                    <p class="mt-1">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($vehicle->status === 'available') bg-green-100 text-green-800
                            @elseif($vehicle->status === 'in_use') bg-blue-100 text-blue-800
                            @elseif($vehicle->status === 'maintenance') bg-yellow-100 text-yellow-800
                            @elseif($vehicle->status === 'out_of_service') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                            @switch($vehicle->status)
                                @case('available') Disponible @break
                                @case('in_use') En utilisation @break
                                @case('maintenance') En maintenance @break
                                @case('out_of_service') Hors service @break
                                @default {{ ucfirst($vehicle->status ?? 'N/A') }}
                            @endswitch
                        </span>
                    </p>
                </div>
            </div>

            <!-- Owner Information -->
            <div class="space-y-4">
                <h4 class="text-md font-medium text-gray-900 border-b border-gray-200 pb-2">Propriétaire</h4>
                
                <div>
                    <label class="block text-sm font-medium text-gray-500">Type de propriétaire</label>
                    <p class="mt-1">
                        @if($vehicle->owner_type === 'client')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                                Client
                            </span>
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
                    </p>
                </div>

                @if($vehicle->owner_type === 'client' && $vehicle->clientOwner)
                <div class="bg-green-50 p-4 rounded-lg">
                    <div class="flex items-center justify-between mb-2">
                        <h5 class="font-medium text-green-900">{{ $vehicle->clientOwner->name }}</h5>
                        <a href="{{ route('crm.clients.show', $vehicle->owner_id) }}" class="text-green-600 hover:text-green-800 text-sm">
                            Voir le profil →
                        </a>
                    </div>
                    @if($vehicle->clientOwner->email)
                    <p class="text-sm text-green-700">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        {{ $vehicle->clientOwner->email }}
                    </p>
                    @endif
                    @if($vehicle->clientOwner->phone)
                    <p class="text-sm text-green-700">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        {{ $vehicle->clientOwner->phone }}
                    </p>
                    @endif
                </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-500">Date de création</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $vehicle->created_at ? $vehicle->created_at->format('d/m/Y H:i') : 'N/A' }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500">Dernière modification</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $vehicle->updated_at ? $vehicle->updated_at->format('d/m/Y H:i') : 'N/A' }}</p>
                </div>
            </div>
        </div>

        @if($vehicle->notes)
        <div class="mt-6 pt-6 border-t border-gray-200">
            <h4 class="text-md font-medium text-gray-900 mb-3">Notes</h4>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $vehicle->notes }}</p>
            </div>
        </div>
        @endif
    </div>

    <!-- Actions Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <h4 class="text-md font-medium text-gray-900 mb-4">Actions rapides</h4>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('vehicles.edit', $vehicle) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-yellow-600 hover:bg-yellow-700">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Modifier le véhicule
            </a>
            
            @if($vehicle->owner_type === 'client' && $vehicle->clientOwner)
            <a href="{{ route('crm.clients.show', $vehicle->owner_id) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Voir le client
            </a>
            @endif
            
            <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce véhicule ? Cette action est irréversible.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Supprimer le véhicule
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
