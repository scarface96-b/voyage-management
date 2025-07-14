@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-8 py-10 bg-white rounded-3xl shadow-2xl max-w-4xl">
    <h1 class="text-4xl font-extrabold mb-8 text-gray-900">Télécharger CMR - Voyage #{{ $voyage->id }}</h1>

    <!-- Voyage Information -->
    <div class="bg-gray-50 p-6 rounded-lg mb-8">
        <h2 class="text-2xl font-semibold mb-4">Informations du voyage</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <strong>Facture:</strong> {{ $voyage->id_facture }}
            </div>
            <div>
                <strong>Type:</strong> {{ ucfirst($voyage->type_voyage) }}
            </div>
            <div>
                <strong>Départ:</strong> {{ $voyage->lieu_depart }}
            </div>
            <div>
                <strong>Arrivée:</strong> {{ $voyage->lieu_arrivee }}
            </div>
            <div>
                <strong>Statut:</strong> 
                <span class="px-2 py-1 rounded text-sm
                    @if($voyage->status === 'initial') bg-gray-200 text-gray-800
                    @elseif($voyage->status === 'attribue') bg-blue-200 text-blue-800
                    @elseif($voyage->status === 'decrochage') bg-yellow-200 text-yellow-800
                    @elseif($voyage->status === 'complet') bg-green-200 text-green-800
                    @else bg-gray-200 text-gray-800
                    @endif">
                    {{ ucfirst($voyage->status) }}
                </span>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 p-4 bg-red-100 text-red-700 rounded">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-100 text-red-700 rounded">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- CMR Upload Forms -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- CMR 1 Upload -->
        <div class="border border-gray-300 rounded-lg p-6">
            <h3 class="text-xl font-semibold mb-4 flex items-center">
                CMR 1 
                @if($voyage->cmr1_status === 'received')
                    <span class="ml-2 px-2 py-1 bg-green-200 text-green-800 text-sm rounded">Reçu</span>
                @elseif($voyage->cmr1_status === 'validated')
                    <span class="ml-2 px-2 py-1 bg-blue-200 text-blue-800 text-sm rounded">Validé</span>
                @else
                    <span class="ml-2 px-2 py-1 bg-gray-200 text-gray-800 text-sm rounded">En attente</span>
                @endif
            </h3>

            @if($voyage->cmr1_status === 'pending')
                <form method="POST" action="{{ route('voyages.cmr.store', $voyage) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="cmr_type" value="cmr1">
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Fichier CMR 1:</label>
                        <input type="file" name="cmr_file" accept=".pdf,.jpg,.jpeg,.png" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                        <p class="text-sm text-gray-500 mt-1">Formats acceptés: PDF, JPG, PNG (max 5MB)</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Notes (optionnel):</label>
                        <textarea name="notes" rows="3" 
                                  class="w-full border border-gray-300 rounded-lg px-3 py-2"
                                  placeholder="Commentaires sur le CMR..."></textarea>
                    </div>

                    <button type="submit" 
                            class="w-full bg-blue-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-blue-700">
                        Télécharger CMR 1
                    </button>
                </form>
            @else
                <div class="text-center py-4">
                    <p class="text-gray-600 mb-2">CMR 1 déjà téléchargé</p>
                    @if($voyage->cmr1_received_at)
                        <p class="text-sm text-gray-500">Reçu le: {{ $voyage->cmr1_received_at->format('d/m/Y H:i') }}</p>
                    @endif
                </div>
            @endif
        </div>

        <!-- CMR 2 Upload (only for aller-retour) -->
        @if($voyage->type_voyage === 'aller-retour')
        <div class="border border-gray-300 rounded-lg p-6">
            <h3 class="text-xl font-semibold mb-4 flex items-center">
                CMR 2 (Retour)
                @if($voyage->cmr2_status === 'received')
                    <span class="ml-2 px-2 py-1 bg-green-200 text-green-800 text-sm rounded">Reçu</span>
                @elseif($voyage->cmr2_status === 'validated')
                    <span class="ml-2 px-2 py-1 bg-blue-200 text-blue-800 text-sm rounded">Validé</span>
                @else
                    <span class="ml-2 px-2 py-1 bg-gray-200 text-gray-800 text-sm rounded">En attente</span>
                @endif
            </h3>

            @if($voyage->cmr2_status === 'pending')
                <form method="POST" action="{{ route('voyages.cmr.store', $voyage) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="cmr_type" value="cmr2">
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Fichier CMR 2:</label>
                        <input type="file" name="cmr_file" accept=".pdf,.jpg,.jpeg,.png" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                        <p class="text-sm text-gray-500 mt-1">Formats acceptés: PDF, JPG, PNG (max 5MB)</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Notes (optionnel):</label>
                        <textarea name="notes" rows="3" 
                                  class="w-full border border-gray-300 rounded-lg px-3 py-2"
                                  placeholder="Commentaires sur le CMR..."></textarea>
                    </div>

                    <button type="submit" 
                            class="w-full bg-blue-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-blue-700">
                        Télécharger CMR 2
                    </button>
                </form>
            @else
                <div class="text-center py-4">
                    <p class="text-gray-600 mb-2">CMR 2 déjà téléchargé</p>
                    @if($voyage->cmr2_received_at)
                        <p class="text-sm text-gray-500">Reçu le: {{ $voyage->cmr2_received_at->format('d/m/Y H:i') }}</p>
                    @endif
                </div>
            @endif
        </div>
        @endif
    </div>

    <!-- Uploaded CMR Documents -->
    @php
        $cmrAttachments = $voyage->attachments()->where('type', 'reception_cmr')->get();
    @endphp

    @if($cmrAttachments->count() > 0)
    <div class="mt-8">
        <h3 class="text-xl font-semibold mb-4">Documents CMR téléchargés</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($cmrAttachments as $attachment)
            <div class="border border-gray-200 rounded-lg p-4 flex items-center justify-between">
                <div>
                    <p class="font-medium">{{ $attachment->filename }}</p>
                    <p class="text-sm text-gray-500">
                        Téléchargé le: {{ $attachment->created_at->format('d/m/Y H:i') }}
                    </p>
                    @if($attachment->notes)
                        <p class="text-sm text-gray-600 mt-1">{{ $attachment->notes }}</p>
                    @endif
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('voyages.cmr.download', [$voyage, $attachment]) }}" 
                       class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">
                        Télécharger
                    </a>
                    @if(Auth::user()->isAdmin() || $attachment->user_id === Auth::id())
                    <form method="POST" action="{{ route('voyages.cmr.delete', [$voyage, $attachment]) }}" 
                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce document?')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">
                            Supprimer
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Navigation -->
    <div class="mt-8 flex justify-between">
        <a href="{{ route('voyages.index') }}" 
           class="bg-gray-300 text-gray-700 font-semibold px-6 py-3 rounded-lg hover:bg-gray-400">
            Retour aux voyages
        </a>
        
        @if($voyage->status === 'complet')
        <div class="text-green-600 font-semibold flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            Voyage complété
        </div>
        @endif
    </div>
</div>
@endsection
