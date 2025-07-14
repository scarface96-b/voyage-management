@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-8 py-10 bg-white rounded-3xl shadow-2xl max-w-4xl">
    <h1 class="text-4xl font-extrabold mb-8 text-gray-900">Modifier le voyage</h1>

    <form @submit.prevent="submitForm" method="POST" action="{{ route('voyages.update', $voyage->id) }}" x-data="voyageForm()">
        @csrf
        @method('PUT')

        <!-- Step navigation -->
        <div class="flex space-x-4 mb-8">
            <template x-for="(stepName, index) in stepNames" :key="index">
                <button type="button"
                        class="px-6 py-3 rounded-full font-semibold text-lg transition-all duration-200 flex items-center gap-2"
                        :class="{
                            'bg-blue-600 text-white shadow-lg': currentStep === index,
                            'bg-gray-200 text-gray-600': currentStep !== index
                        }"
                        @click="goToStep(index)"
                        :disabled="index > currentStep + 1"
                        :aria-disabled="index > currentStep + 1 ? 'true' : 'false'">
                    <span>Step <span x-text="index + 1"></span>:</span>
                    <span x-text="stepName"></span>
                </button>
            </template>
        </div>

        <!-- Step 1: Client -->
        <div x-show="currentStep === 0" class="space-y-6">
            <label class="block text-lg font-semibold">Client (Connaisseur):</label>
            <select name="client_id" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg" required>
                <option value="">-- Choisir un client --</option>
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}" {{ $client->id == old('client_id', $voyage->client_id) ? 'selected' : '' }}>
                        {{ $client->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Step 2: Type de Voyage -->
        <div x-show="currentStep === 1" class="space-y-6">
            <label class="block text-lg font-semibold">Type de voyage:</label>
            <select name="type_voyage" x-model="typeVoyage" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg" required>
                <option value="aller" {{ old('type_voyage', $voyage->type_voyage) == 'aller' ? 'selected' : '' }}>Aller simple</option>
                <option value="aller-retour" {{ old('type_voyage', $voyage->type_voyage) == 'aller-retour' ? 'selected' : '' }}>Aller-retour</option>
                <option value="multi" {{ old('type_voyage', $voyage->type_voyage) == 'multi' ? 'selected' : '' }}>Multi-destination</option>
            </select>
        </div>

        <!-- Step 3: Lieux -->
        <div x-show="currentStep === 2" class="space-y-6">
            <label class="block text-lg font-semibold">Lieu de départ:</label>
            <input type="text" name="lieu_depart" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg"
                   value="{{ old('lieu_depart', $voyage->lieu_depart) }}" required>

            <label class="block text-lg font-semibold">Lieu d’arrivée:</label>
            <input type="text" name="lieu_arrivee" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg"
                   value="{{ old('lieu_arrivee', $voyage->lieu_arrivee) }}" required>
        </div>

        <!-- Step 4: Dates -->
        <div x-show="currentStep === 3" class="space-y-6">
            <label class="block text-lg font-semibold">Date de départ:</label>
            <input type="datetime-local" name="date_depart" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg"
                   value="{{ old('date_depart', \Carbon\Carbon::parse($voyage->date_depart)->format('Y-m-d\TH:i')) }}" required>

            <div x-show="typeVoyage === 'aller-retour'">
                <label class="block text-lg font-semibold">Date de retour:</label>
                <input type="datetime-local" name="date_retour" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg"
                       value="{{ old('date_retour', $voyage->date_retour ? \Carbon\Carbon::parse($voyage->date_retour)->format('Y-m-d\TH:i') : '') }}">
            </div>
        </div>

        <!-- Step 5: Détails supplémentaires -->
        <div x-show="currentStep === 4" class="space-y-6">
            <label class="block text-lg font-semibold">Chauffeur:</label>
            <select name="driver_id" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg">
                <option value="">-- Sélectionner un chauffeur --</option>
                @foreach ($drivers as $driver)
                    <option value="{{ $driver->id }}" {{ $driver->id == old('driver_id', $voyage->driver_id) ? 'selected' : '' }}>
                        {{ $driver->name }}
                    </option>
                @endforeach
            </select>

            <label class="block text-lg font-semibold">Fournisseur:</label>
            <select name="fournisseur_id" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg">
                <option value="">-- Sélectionner un fournisseur --</option>
                @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ $supplier->id == old('fournisseur_id', $voyage->fournisseur_id) ? 'selected' : '' }}>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>

            <label class="block text-lg font-semibold">Commentaires:</label>
            <textarea name="commentaire" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg">{{ old('commentaire', $voyage->commentaire) }}</textarea>

            <div class="flex space-x-6 mt-4">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="special_refrigerated" class="form-checkbox h-5 w-5 text-blue-600"
                        {{ old('special_refrigerated', $voyage->special_refrigerated) ? 'checked' : '' }}>
                    Réfrigéré
                </label>
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="special_dangerous" class="form-checkbox h-5 w-5 text-blue-600"
                        {{ old('special_dangerous', $voyage->special_dangerous) ? 'checked' : '' }}>
                    Dangereux
                </label>
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="special_fragile" class="form-checkbox h-5 w-5 text-blue-600"
                        {{ old('special_fragile', $voyage->special_fragile) ? 'checked' : '' }}>
                    Fragile
                </label>
            </div>
        </div>

        <!-- Navigation -->
        <div class="mt-10 flex justify-between">
            <button type="button" @click="prevStep"
                    x-show="currentStep > 0"
                    class="bg-gray-300 text-gray-700 font-semibold px-6 py-3 rounded-lg hover:bg-gray-400">
                Précédent
            </button>

            <button type="button" @click="nextStep"
                    x-show="currentStep < stepNames.length - 1"
                    class="bg-blue-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-blue-700 ml-auto">
                Suivant
            </button>

            <button type="submit"
                    x-show="currentStep === stepNames.length - 1"
                    class="bg-green-600 text-white font-semibold px-8 py-3 rounded-lg hover:bg-green-700 ml-auto">
                Soumettre
            </button>
        </div>
    </form>
</div>

<script>
function voyageForm() {
    return {
        currentStep: 0,
        typeVoyage: '{{ old("type_voyage", $voyage->type_voyage) }}',
        stepNames: ['Client', 'Type de Voyage', 'Lieux', 'Dates', 'Détails'],
        nextStep() {
            if (this.currentStep < this.stepNames.length - 1) this.currentStep++;
        },
        prevStep() {
            if (this.currentStep > 0) this.currentStep--;
        },
        goToStep(index) {
            this.currentStep = index;
        },
        submitForm() {
            document.querySelector('form').submit();
        }
    };
}
</script>
@endsection
