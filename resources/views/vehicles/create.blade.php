@extends('layouts.admin')

@section('title', 'Créer un Nouveau Véhicule')
@section('page-title', 'Créer un Nouveau Véhicule')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <form action="{{ route('vehicles.store') }}" method="POST" class="space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Marque -->
            <div>
                <label for="brand" class="block text-sm font-medium text-gray-700">Marque</label>
                <input type="text" name="brand" id="brand" value="{{ old('brand') }}" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                @error('brand')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Modèle -->
            <div>
                <label for="model" class="block text-sm font-medium text-gray-700">Modèle</label>
                <input type="text" name="model" id="model" value="{{ old('model') }}" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                @error('model')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Immatriculation -->
            <div>
                <label for="registration_number" class="block text-sm font-medium text-gray-700">Immatriculation</label>
                <input type="text" name="registration_number" id="registration_number" value="{{ old('registration_number') }}" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                @error('registration_number')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Année -->
            <div>
                <label for="year" class="block text-sm font-medium text-gray-700">Année</label>
                <input type="number" name="year" id="year" value="{{ old('year') }}" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                @error('year')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('vehicles.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600">
                Annuler
            </a>
            <button type="submit" class="inline-flex items-center px-4 py-2 rounded-md bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600 shadow">
                Créer le Véhicule
            </button>
        </div>
    </form>
</div>
@endsection
