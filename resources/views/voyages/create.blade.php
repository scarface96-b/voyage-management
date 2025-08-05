@extends('layouts.admin')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 py-8">
    <div class="container mx-auto px-4 max-w-5xl" x-data="voyageForm()">
        <!-- Header Section -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-4">
                Créer un nouveau voyage
            </h1>
            <p class="text-gray-600 text-lg">Suivez les étapes pour créer votre voyage</p>
        </div>

        @if ($errors->any())
            <div class="mb-8 bg-red-50 border-l-4 border-red-400 p-6 rounded-r-xl shadow-sm">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Erreurs détectées:</h3>
                        <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('voyages.store') }}" @submit="submitForm" class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            @csrf

            <!-- Progress Steps -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-8 py-6">
                <div class="flex justify-between items-center">
                    <template x-for="(stepName, index) in stepNames" :key="index">
                        <div class="flex items-center" :class="{ 'flex-1': index < stepNames.length - 1 }">
                            <div class="relative">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center text-sm font-bold transition-all duration-300"
                                     :class="{
                                         'bg-white text-blue-600 shadow-lg scale-110': currentStep === index,
                                         'bg-blue-500 text-white': currentStep > index,
                                         'bg-blue-400 bg-opacity-50 text-blue-100': currentStep < index
                                     }">
                                    <span x-show="currentStep > index">✓</span>
                                    <span x-show="currentStep <= index" x-text="index + 1"></span>
                                </div>
                                <div class="absolute -bottom-8 left-1/2 transform -translate-x-1/2 w-24 text-center">
                                    <span class="text-xs font-medium text-white opacity-90" x-text="stepName"></span>
                                </div>
                            </div>
                            <div x-show="index < stepNames.length - 1" class="flex-1 h-1 mx-4 rounded-full"
                                 :class="{
                                     'bg-white': currentStep > index,
                                     'bg-blue-400 bg-opacity-50': currentStep <= index
                                 }"></div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Form Content -->
            <div class="p-8 pt-16">
                <!-- Step 1: Facture and Client -->
                <div x-show="currentStep === 0" class="space-y-8" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-4" x-transition:enter-end="opacity-100 transform translate-x-0">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="block text-lg font-semibold text-gray-700 mb-3">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                                        <path fill-rule="evenodd" d="M4 5a2 2 0 012-2v1a1 1 0 102 0V3h2v1a1 1 0 102 0V3a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path>
                                    </svg>
                                    Numéro de facture *
                                </span>
                            </label>
                            <div class="flex space-x-3">
                                <input type="text" name="id_facture" x-model="invoiceNumber" readonly
                                       class="flex-1 border-2 border-gray-200 rounded-xl px-4 py-4 text-lg bg-gray-50 text-gray-700" 
                                       placeholder="Sera généré automatiquement">
                                <button type="button" @click="generateInvoiceNumber"
                                        class="px-6 py-4 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition-all duration-200 flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"></path>
                                    </svg>
                                    Générer un numéro unique
                                </button>
                            </div>
                            <div x-show="invoiceNumber" class="flex items-center text-green-600 text-sm mt-2">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                Numéro de facture saisi.
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-lg font-semibold text-gray-700 mb-3">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                    </svg>
                                    Client (Fournisseur)
                                </span>
                            </label>
                            <select name="fournisseur_id" 
                                    class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-200" required>
                                <option value="">-- Sélectionner un client --</option>
                                @foreach ($clients as $client)
                                    <option value="{{ $client->id }}" data-type="client">{{ $client->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Type de Voyage -->
                <div x-show="currentStep === 1" class="space-y-8" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-4" x-transition:enter-end="opacity-100 transform translate-x-0">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="space-y-2">
                            <label class="block text-lg font-semibold text-gray-700 mb-3">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    Type de voyage
                                </span>
                            </label>
                            <select name="type_voyage" x-model="typeVoyage" 
                                    class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-200" required>
                                <option value="aller">Aller simple</option>
                                <option value="retour">Retour</option>
                                <option value="aller-retour">Aller-retour</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-lg font-semibold text-gray-700 mb-3">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-orange-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"></path>
                                        <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1V8a1 1 0 00-1-1h-3z"></path>
                                    </svg>
                                    Matricule du tracteur
                                </span>
                            </label>
                            <input type="text" name="matricule_tracteur" 
                                   class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-200" 
                                   placeholder="Ex: TR-123-AB" required>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-lg font-semibold text-gray-700 mb-3">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"></path>
                                        <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1V8a1 1 0 00-1-1h-3z"></path>
                                    </svg>
                                    Matricule S/R
                                </span>
                            </label>
                            <input type="text" name="matricule_sr" 
                                   class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-200" 
                                   placeholder="Ex: SR-456-CD" required>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Lieux -->
                <div x-show="currentStep === 2" class="space-y-8" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-4" x-transition:enter-end="opacity-100 transform translate-x-0">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="block text-lg font-semibold text-gray-700 mb-3">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                    </svg>
                                    Lieu de départ
                                </span>
                            </label>
                            <input type="text" name="depart_place_type" 
                                   class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-200" 
                                   placeholder="Ex: Paris, France" required>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-lg font-semibold text-gray-700 mb-3">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                    </svg>
                                    Lieu d'arrivée
                                </span>
                            </label>
                            <input type="text" name="arrive_place_type" 
                                   class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-200" 
                                   placeholder="Ex: Lyon, France" required>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Dates -->
                <div x-show="currentStep === 3" class="space-y-8" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-4" x-transition:enter-end="opacity-100 transform translate-x-0">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="block text-lg font-semibold text-gray-700 mb-3">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                    </svg>
                                    Date de réception
                                </span>
                            </label>
                            <input type="date" name="date_recu" 
                                   class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-200" required>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-lg font-semibold text-gray-700 mb-3">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                    </svg>
                                    Échéance
                                </span>
                            </label>
                            <input type="date" name="echeances" 
                                   class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-200" required>
                        </div>
                    </div>
                </div>

                <!-- Step 5: Montants et Modalités -->
                <div x-show="currentStep === 4" class="space-y-8" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-4" x-transition:enter-end="opacity-100 transform translate-x-0">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="space-y-2">
                            <label class="block text-lg font-semibold text-gray-700 mb-3">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
                                    </svg>
                                    Montant d'achat
                                </span>
                            </label>
                            <input type="number" step="0.01" min="0" name="montant_achat" 
                                   class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-200" 
                                   placeholder="0.00" required>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-lg font-semibold text-gray-700 mb-3">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
                                    </svg>
                                    Montant de vente
                                </span>
                            </label>
                            <input type="number" step="0.01" min="0" name="montant_vente" 
                                   class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-200" 
                                   placeholder="0.00" required>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-lg font-semibold text-gray-700 mb-3">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                    </svg>
                                    Modalités de paiement
                                </span>
                            </label>
                            <select name="modalites_paiement" 
                                    class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-200" required>
                                <option value="">-- Choisir une modalité --</option>
                                <option value="cash">Cash</option>
                                <option value="cheque">Chèque</option>
                                <option value="virement">Virement</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Step 6: Détails -->
                <div x-show="currentStep === 5" class="space-y-8" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-4" x-transition:enter-end="opacity-100 transform translate-x-0">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="block text-lg font-semibold text-gray-700 mb-3">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                    </svg>
                                    Chauffeur
                                </span>
                            </label>
                            <select name="driver_id" 
                                    class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-200">
                                <option value="">-- Sélectionner un chauffeur --</option>
                                @foreach ($drivers as $driver)
                                    <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-lg font-semibold text-gray-700 mb-3">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                    </svg>
                                    Commentaires
                                </span>
                            </label>
                            <textarea name="commentaire" rows="4" 
                                      class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-200" 
                                      placeholder="Informations supplémentaires..."></textarea>
                        </div>
                    </div>

                    <!-- Vehicle Assignment Section -->
                    <div class="bg-blue-50 rounded-2xl p-6">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"></path>
                                <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1V8a1 1 0 00-1-1h-3z"></path>
                            </svg>
                            Assigner un Véhicule
                        </h3>
                        
                        <!-- Vehicle Owner Type Selection -->
                        <div class="mb-4">
                            <label class="block text-md font-medium text-gray-700 mb-3">Type de véhicule</label>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl hover:border-blue-300 transition-colors cursor-pointer">
                                    <input type="radio" name="vehicle_owner_type" value="company" x-model="vehicleOwnerType" class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500">
                                    <div class="ml-3">
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm3 1h6v4H7V5zm0 6h6v2H7v-2z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span class="font-medium text-gray-700">Véhicules de l'entreprise</span>
                                        </div>
                                    </div>
                                </label>

                                <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl hover:border-green-300 transition-colors cursor-pointer">
                                    <input type="radio" name="vehicle_owner_type" value="client" x-model="vehicleOwnerType" class="w-5 h-5 text-green-600 rounded focus:ring-green-500">
                                    <div class="ml-3">
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span class="font-medium text-gray-700">Véhicules du client</span>
                                        </div>
                                    </div>
                                </label>

                                <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl hover:border-purple-300 transition-colors cursor-pointer">
                                    <input type="radio" name="vehicle_owner_type" value="subcontractor" x-model="vehicleOwnerType" class="w-5 h-5 text-purple-600 rounded focus:ring-purple-500">
                                    <div class="ml-3">
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 mr-2 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span class="font-medium text-gray-700">Véhicules de sous-traitant</span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Vehicle Selection -->
                        <div class="mb-4" x-show="vehicleOwnerType">
                            <label class="block text-md font-medium text-gray-700 mb-3">Sélectionner un véhicule</label>
                            <select name="vehicle_id" x-model="selectedVehicle"
                                    class="w-full border-2 border-gray-200 rounded-xl px-4 py-4 text-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-200">
                                <option value="">-- Sélectionner un véhicule --</option>
                                <template x-for="vehicle in filteredVehicles" :key="vehicle.id">
                                    <option :value="vehicle.id" x-text="vehicle.display_name || (vehicle.name + ' - ' + vehicle.registration_number)"></option>
                                </template>
                            </select>
                            <p x-show="vehicleOwnerType && filteredVehicles.length === 0" class="text-sm text-orange-600 mt-2">
                                Aucun véhicule disponible pour ce type
                            </p>
                        </div>
                    </div>

                    <!-- Special Options -->
                    <div class="bg-gray-50 rounded-2xl p-6">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            Options spéciales
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl hover:border-blue-300 transition-colors cursor-pointer">
                                <input type="checkbox" name="special_refrigerated" class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500" value="1">
                                <div class="ml-3">
                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 2a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V4a2 2 0 00-2-2H4zm3 8a1 1 0 011-1h4a1 1 0 110 2H8a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="font-medium text-gray-700">Réfrigéré</span>
                                    </div>
                                    <p class="text-sm text-gray-500">Transport frigorifique</p>
                                </div>
                            </label>

                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl hover:border-red-300 transition-colors cursor-pointer">
                                <input type="checkbox" name="special_dangerous" class="w-5 h-5 text-red-600 rounded focus:ring-red-500" value="1">
                                <div class="ml-3">
                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 mr-2 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="font-medium text-gray-700">Dangereux</span>
                                    </div>
                                    <p class="text-sm text-gray-500">Matières dangereuses</p>
                                </div>
                            </label>

                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl hover:border-yellow-300 transition-colors cursor-pointer">
                                <input type="checkbox" name="special_fragile" class="w-5 h-5 text-yellow-600 rounded focus:ring-yellow-500" value="1">
                                <div class="ml-3">
                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 mr-2 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M3 6a3 3 0 013-3h10a1 1 0 01.8 1.6L14.25 8l2.55 3.4A1 1 0 0116 13H6a1 1 0 00-1 1v3a1 1 0 11-2 0V6z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="font-medium text-gray-700">Fragile</span>
                                    </div>
                                    <p class="text-sm text-gray-500">Marchandises fragiles</p>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <div class="flex justify-between items-center pt-8 border-t border-gray-200">
                    <button type="button" @click="prevStep"
                            x-show="currentStep > 0"
                            class="flex items-center px-6 py-3 bg-gray-100 text-gray-700 font-semibold rounded-xl hover:bg-gray-200 transition-all duration-200">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        Précédent
                    </button>

                    <div class="flex space-x-4">
                        <button type="button" @click="nextStep"
                                x-show="currentStep < stepNames.length - 1"
                                class="flex items-center px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-purple-700 transition-all duration-200 shadow-lg">
                            Suivant
                            <svg class="w-5 h-5 ml-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </button>

                        <button type="submit"
                                x-show="currentStep === stepNames.length - 1"
                                class="flex items-center px-8 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white font-semibold rounded-xl hover:from-green-700 hover:to-emerald-700 transition-all duration-200 shadow-lg">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Créer le voyage
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Alpine.js logic -->
<script>
function voyageForm() {
    return {
        currentStep: 0,
        typeVoyage: 'aller',
        stepNames: ['Facture & Client', 'Type de Voyage', 'Lieux', 'Dates', 'Montants & Paiement', 'Détails'],
        
        // Invoice number
        invoiceNumber: '',
        
        // Vehicle selection data
        vehicleOwnerType: '',
        selectedVehicle: '',
        selectedClient: '',
        allVehicles: [],
        
        // Initialize component
        init() {
            this.loadVehicles();
            this.watchClientSelection();
            this.generateInvoiceNumber(); // Auto-generate on load
        },
        
        // Generate invoice number
        async generateInvoiceNumber() {
            try {
                const today = new Date();
                const year = today.getFullYear();
                const month = String(today.getMonth() + 1).padStart(2, '0');
                const day = String(today.getDate()).padStart(2, '0');
                const dateStr = `${year}${month}${day}`;
                
                // Always use the proper format FAC-YYYYMMDD-XXXX
                // Try to get next sequence from server, but always use proper format
                try {
                    const response = await fetch('/api/invoice/next-sequence', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                        },
                        body: JSON.stringify({ date: dateStr })
                    });
                    
                    if (response.ok) {
                        const data = await response.json();
                        this.invoiceNumber = `FAC-${dateStr}-${String(data.sequence).padStart(4, '0')}`;
                        console.log('Generated invoice number from API:', this.invoiceNumber);
                        return;
                    }
                } catch (apiError) {
                    console.warn('API call failed, using fallback:', apiError);
                }
                
                // Fallback: still use proper format but with 4-digit sequence
                const sequence = String(Math.floor(Math.random() * 9000) + 1000).padStart(4, '0'); // 1000-9999, padded to 4 digits
                this.invoiceNumber = `FAC-${dateStr}-${sequence}`;
                console.log('Generated invoice number (fallback):', this.invoiceNumber);
                
            } catch (error) {
                console.error('Error generating invoice number:', error);
                // Final fallback: still use proper format
                const today = new Date();
                const year = today.getFullYear();
                const month = String(today.getMonth() + 1).padStart(2, '0');
                const day = String(today.getDate()).padStart(2, '0');
                const dateStr = `${year}${month}${day}`;
                const sequence = String(Math.floor(Math.random() * 9000) + 1000).padStart(4, '0'); // 1000-9999, padded to 4 digits
                this.invoiceNumber = `FAC-${dateStr}-${sequence}`;
                console.log('Generated invoice number (final fallback):', this.invoiceNumber);
            }
        },
        
        // Watch for client selection changes
        watchClientSelection() {
            const clientSelect = document.querySelector('select[name="fournisseur_id"]');
            if (clientSelect) {
                clientSelect.addEventListener('change', (e) => {
                    this.selectedClient = e.target.value;
                    console.log('Client selected:', this.selectedClient);
                    // Reset vehicle selection when client changes
                    if (this.vehicleOwnerType === 'client') {
                        this.selectedVehicle = '';
                    }
                });
            }
        },
        
        // Load all vehicles from API
        async loadVehicles() {
            try {
                const response = await fetch('/api/test/vehicles/all-with-owners', {
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    this.allVehicles = data.data || [];
                    console.log('Loaded vehicles:', this.allVehicles);
                } else {
                    console.error('Failed to load vehicles');
                    this.allVehicles = [];
                }
            } catch (error) {
                console.error('Error loading vehicles:', error);
                this.allVehicles = [];
            }
        },
        
        // Computed property for filtered vehicles
        get filteredVehicles() {
            if (!this.vehicleOwnerType) {
                return [];
            }
            
            console.log('Filtering vehicles:', {
                vehicleOwnerType: this.vehicleOwnerType,
                selectedClient: this.selectedClient,
                allVehicles: this.allVehicles
            });
            
            return this.allVehicles.filter(vehicle => {
                switch (this.vehicleOwnerType) {
                    case 'company':
                        return vehicle.owner_type === 'company' || !vehicle.owner_type;
                    case 'client':
                        // If a client is selected, show only that client's vehicles
                        if (this.selectedClient) {
                            const matches = vehicle.owner_type === 'client' && 
                                           parseInt(vehicle.owner_id) === parseInt(this.selectedClient);
                            console.log('Vehicle check:', {
                                vehicle: vehicle,
                                owner_type: vehicle.owner_type,
                                owner_id: vehicle.owner_id,
                                selectedClient: this.selectedClient,
                                matches: matches
                            });
                            return matches;
                        }
                        // Otherwise, show all client vehicles
                        return vehicle.owner_type === 'client';
                    case 'subcontractor':
                        return vehicle.owner_type === 'subcontractor';
                    default:
                        return false;
                }
            });
        },

        nextStep() {
            if (this.validateStep()) {
                if (this.currentStep < this.stepNames.length - 1) this.currentStep++;
            }
        },
        prevStep() {
            if (this.currentStep > 0) this.currentStep--;
        },
        goToStep(index) {
            if (index < this.currentStep || this.validateStep()) {
                this.currentStep = index;
            }
        },
        submitForm(event) {
            if (this.validateStep()) {
                event.target.submit();
            }
        },
        validateStep() {
            let valid = true;
            if (this.currentStep === 0) {
                const fournisseur = document.querySelector('select[name="fournisseur_id"]');
                if (!this.invoiceNumber) {
                    this.showAlert('Veuillez générer un numéro de facture.');
                    valid = false;
                }
                if (!fournisseur.value) {
                    this.showAlert('Veuillez sélectionner un fournisseur.');
                    valid = false;
                }
            } else if (this.currentStep === 1) {
                const typeVoyage = document.querySelector('select[name="type_voyage"]');
                if (!typeVoyage.value) {
                    this.showAlert('Veuillez sélectionner un type de voyage.');
                    valid = false;
                }
            } else if (this.currentStep === 2) {
                const departPlace = document.querySelector('input[name="depart_place_type"]');
                const arrivePlace = document.querySelector('input[name="arrive_place_type"]');
                if (!departPlace.value) {
                    this.showAlert('Veuillez entrer le lieu de départ.');
                    valid = false;
                }
                if (!arrivePlace.value) {
                    this.showAlert('Veuillez entrer le lieu d\'arrivée.');
                    valid = false;
                }
            } else if (this.currentStep === 3) {
                const dateRecu = document.querySelector('input[name="date_recu"]');
                const echeances = document.querySelector('input[name="echeances"]');
                if (!dateRecu.value) {
                    this.showAlert('Veuillez sélectionner la date de réception.');
                    valid = false;
                }
                if (!echeances.value) {
                    this.showAlert('Veuillez sélectionner l\'échéance.');
                    valid = false;
                }
            } else if (this.currentStep === 4) {
                const montantAchat = document.querySelector('input[name="montant_achat"]');
                const montantVente = document.querySelector('input[name="montant_vente"]');
                const modalitesPaiement = document.querySelector('select[name="modalites_paiement"]');
                if (!montantAchat.value) {
                    this.showAlert('Veuillez entrer le montant d\'achat.');
                    valid = false;
                }
                if (!montantVente.value) {
                    this.showAlert('Veuillez entrer le montant de vente.');
                    valid = false;
                }
                if (!modalitesPaiement.value) {
                    this.showAlert('Veuillez sélectionner les modalités de paiement.');
                    valid = false;
                }
            }
            return valid;
        },
        showAlert(message) {
            // Create a modern toast notification
            const toast = document.createElement('div');
            toast.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300';
            toast.textContent = message;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.classList.remove('translate-x-full');
            }, 100);
            
            setTimeout(() => {
                toast.classList.add('translate-x-full');
                setTimeout(() => {
                    document.body.removeChild(toast);
                }, 300);
            }, 3000);
        }
    };
}
</script>
@endsection
