<template>
  <div>
    <h2 class="text-xl font-semibold mb-6">Étape 4: Révision et Confirmation</h2>
    
    <!-- Client & Type Section -->
    <div class="bg-gray-50 p-4 rounded-lg mb-4">
      <h3 class="text-lg font-semibold mb-3">Client et Type de Voyage</h3>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <p class="text-sm text-gray-600">Numéro de Facture:</p>
          <p class="font-medium">{{ formData.invoiceNumber || 'Non spécifié' }}</p>
        </div>
        <div>
          <p class="text-sm text-gray-600">Client ID:</p>
          <p class="font-medium">{{ formData.client_id || 'Non spécifié' }}</p>
        </div>
        <div>
          <p class="text-sm text-gray-600">Type de Voyage:</p>
          <p class="font-medium">{{ getVoyageTypeLabel(formData.type_voyage) }}</p>
        </div>
        <div>
          <p class="text-sm text-gray-600">Type de Transport:</p>
          <p class="font-medium">{{ formData.transportType || 'Non spécifié' }}</p>
        </div>
      </div>
    </div>

    <!-- Route Section -->
    <div class="bg-blue-50 p-4 rounded-lg mb-4">
      <h3 class="text-lg font-semibold mb-3">Itinéraire</h3>
      
      <!-- Single Route -->
      <div v-if="formData.type_voyage !== 'multi_destination'">
        <div class="grid grid-cols-2 gap-4 mb-2">
          <div>
            <p class="text-sm text-gray-600">Lieu de Départ:</p>
            <p class="font-medium">{{ formData.depart_place_type || 'Non spécifié' }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-600">Lieu d'Arrivée:</p>
            <p class="font-medium">{{ formData.arrive_place_type || 'Non spécifié' }}</p>
          </div>
        </div>
        
        <!-- Intermediate Stops -->
        <div v-if="formData.intermediate_stops && formData.intermediate_stops.length > 0">
          <p class="text-sm text-gray-600 mb-1">Arrêts Intermédiaires:</p>
          <ul class="list-disc list-inside">
            <li v-for="(stop, index) in formData.intermediate_stops" :key="index" class="text-sm">{{ stop }}</li>
          </ul>
        </div>
      </div>

      <!-- Multi-destination Routes -->
      <div v-if="formData.type_voyage === 'multi_destination' && formData.multiRoutes">
        <p class="text-sm text-gray-600 mb-2">Itinéraires Multi-destinations:</p>
        <div v-for="(route, index) in formData.multiRoutes" :key="index" class="grid grid-cols-2 gap-4 mb-2 p-2 border rounded">
          <div>
            <p class="text-xs text-gray-500">Départ {{ index + 1 }}:</p>
            <p class="font-medium">{{ route.depart || 'Non spécifié' }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Arrivée {{ index + 1 }}:</p>
            <p class="font-medium">{{ route.arrive || 'Non spécifié' }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Schedule Section -->
    <div class="bg-green-50 p-4 rounded-lg mb-4">
      <h3 class="text-lg font-semibold mb-3">Horaires</h3>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <p class="text-sm text-gray-600">Date de Départ:</p>
          <p class="font-medium">{{ formData.date_depart || 'Non spécifiée' }}</p>
        </div>
        <div>
          <p class="text-sm text-gray-600">Heure de Départ:</p>
          <p class="font-medium">{{ formData.heure_depart || 'Non spécifiée' }}</p>
        </div>
        <div v-if="formData.type_voyage === 'aller_retour'">
          <p class="text-sm text-gray-600">Date de Retour:</p>
          <p class="font-medium">{{ formData.date_retour || 'Non spécifiée' }}</p>
        </div>
        <div v-if="formData.type_voyage === 'aller_retour'">
          <p class="text-sm text-gray-600">Heure de Retour:</p>
          <p class="font-medium">{{ formData.heure_retour || 'Non spécifiée' }}</p>
        </div>
        <div>
          <p class="text-sm text-gray-600">Durée Estimée:</p>
          <p class="font-medium">{{ formData.estimated_duration || 'Non spécifiée' }}</p>
        </div>
      </div>
    </div>

    <!-- Transport Details Section -->
    <div class="bg-yellow-50 p-4 rounded-lg mb-4">
      <h3 class="text-lg font-semibold mb-3">Détails du Transport</h3>
      <div class="grid grid-cols-2 gap-4 mb-3">
        <div>
          <p class="text-sm text-gray-600">Description de la Cargaison:</p>
          <p class="font-medium">{{ formData.cargoDescription || 'Non spécifiée' }}</p>
        </div>
        <div>
          <p class="text-sm text-gray-600">Poids:</p>
          <p class="font-medium">{{ formData.weight ? `${formData.weight} ${formData.volumeUnit || ''}` : 'Non spécifié' }}</p>
        </div>
      </div>
      
      <!-- Special Conditions -->
      <div v-if="formData.specialConditions">
        <p class="text-sm text-gray-600 mb-1">Conditions Spéciales:</p>
        <div class="flex flex-wrap gap-2">
          <span v-if="formData.specialConditions.refrigerated" class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">Transport réfrigéré</span>
          <span v-if="formData.specialConditions.dangerous" class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs">Matières dangereuses</span>
          <span v-if="formData.specialConditions.fragile" class="px-2 py-1 bg-orange-100 text-orange-800 rounded text-xs">Marchandises fragiles</span>
          <span v-if="!formData.specialConditions.refrigerated && !formData.specialConditions.dangerous && !formData.specialConditions.fragile" class="text-gray-500 text-sm">Aucune</span>
        </div>
      </div>
    </div>

    <!-- Assignment Section -->
    <div class="bg-purple-50 p-4 rounded-lg mb-6">
      <h3 class="text-lg font-semibold mb-3">Affectations</h3>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <p class="text-sm text-gray-600">Chauffeur:</p>
          <p class="font-medium">{{ formData.driver_id || 'Non assigné' }}</p>
        </div>
        <div>
          <p class="text-sm text-gray-600">Véhicule:</p>
          <p class="font-medium">{{ formData.vehicle_id || 'Non assigné' }}</p>
        </div>
      </div>
    </div>

    <!-- Confirmation -->
    <div class="bg-white p-4 border-2 border-gray-200 rounded-lg">
      <label class="flex items-center space-x-3">
        <input type="checkbox" v-model="localData.confirm" class="w-4 h-4 text-blue-600" />
        <span class="text-lg font-medium">Je confirme que tous les détails sont corrects</span>
      </label>
    </div>
  </div>
</template>

<script>
export default {
  props: ['formData'],
  data() {
    return {
      localData: { ...this.formData },
    };
  },
  watch: {
    localData: {
      handler(newVal) {
        this.$emit('update:modelValue', newVal);
      },
      deep: true,
    },
    formData: {
      handler(newVal) {
        this.localData = { ...newVal };
      },
      deep: true,
    }
  },
  methods: {
    getVoyageTypeLabel(type) {
      const labels = {
        'aller_simple': 'Aller simple',
        'aller_retour': 'Aller-retour',
        'multi_destination': 'Multi-destination'
      };
      return labels[type] || 'Non spécifié';
    }
  },
};
</script>
